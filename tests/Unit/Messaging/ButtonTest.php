<?php

declare(strict_types=1);

namespace Fapost\Foundation\Tests\Unit\Messaging;

use Fapost\Foundation\Messaging\Button;
use Fapost\Foundation\Messaging\ButtonAction;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ButtonTest extends TestCase
{
    /**
     * @return array<string, array{ButtonAction}>
     */
    public static function nonCallbackActions(): array
    {
        return [
            'reply'          => [ButtonAction::Reply],
            'share contact'  => [ButtonAction::ShareContact],
            'share location' => [ButtonAction::ShareLocation],
        ];
    }

    /**
     * @return array<string, array{ButtonAction}>
     */
    public static function urlActions(): array
    {
        return [
            'open url'     => [ButtonAction::OpenUrl],
            'open web app' => [ButtonAction::OpenWebApp],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function refusedUrls(): array
    {
        return [
            'empty'           => [''],
            'http'            => ['http://example.com/form'],
            'no host'         => ['https://'],
            'relative'        => ['/tma/form/1'],
            'javascript'      => ['javascript:alert(1)'],
            'scheme-relative' => ['//example.com/form'],
        ];
    }

    public function test_a_callback_button_keeps_its_label_and_payload(): void
    {
        $button = new Button('Yes', payload: 'abc');

        $this->assertSame('Yes', $button->label);
        $this->assertSame(ButtonAction::Callback, $button->action);
        $this->assertSame('abc', $button->payload);
    }

    public function test_a_payload_of_exactly_the_limit_is_accepted(): void
    {
        $button = new Button('Yes', payload: str_repeat('a', Button::MAX_PAYLOAD_BYTES));

        $this->assertSame(Button::MAX_PAYLOAD_BYTES, mb_strlen((string) $button->payload, '8bit'));
    }

    public function test_the_limit_counts_bytes_not_characters(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Yes', payload: str_repeat('ж', 33));
    }

    public function test_a_payload_over_the_limit_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Yes', payload: str_repeat('a', Button::MAX_PAYLOAD_BYTES + 1));
    }

    public function test_an_empty_label_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('', payload: 'abc');
    }

    public function test_a_callback_button_without_a_payload_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Yes');
    }

    public function test_a_callback_button_with_an_empty_payload_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Yes', ButtonAction::Callback, '');
    }

    #[DataProvider('nonCallbackActions')]
    public function test_other_actions_need_no_payload(ButtonAction $action): void
    {
        $button = new Button('Go', $action);

        $this->assertNull($button->payload);
    }

    #[DataProvider('nonCallbackActions')]
    public function test_other_actions_reject_a_payload(ButtonAction $action): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Go', $action, 'abc');
    }

    #[DataProvider('urlActions')]
    public function test_a_url_button_keeps_its_https_url(ButtonAction $action): void
    {
        $button = new Button('Open form', $action, url: 'https://acme.example.com/tma/form/1?token=abc');

        $this->assertSame($action, $button->action);
        $this->assertSame('https://acme.example.com/tma/form/1?token=abc', $button->url);
        $this->assertNull($button->payload);
    }

    #[DataProvider('urlActions')]
    public function test_the_https_scheme_is_matched_case_insensitively(ButtonAction $action): void
    {
        $button = new Button('Open form', $action, url: 'HTTPS://acme.example.com/f/abc');

        $this->assertSame('HTTPS://acme.example.com/f/abc', $button->url);
    }

    #[DataProvider('urlActions')]
    public function test_a_url_button_without_a_url_is_rejected(ButtonAction $action): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Open form', $action);
    }

    #[DataProvider('refusedUrls')]
    public function test_a_web_app_button_refuses_a_url_that_is_not_absolute_https(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Open form', ButtonAction::OpenWebApp, url: $url);
    }

    #[DataProvider('refusedUrls')]
    public function test_a_url_button_refuses_a_url_that_is_not_absolute_https(string $url): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Open', ButtonAction::OpenUrl, url: $url);
    }

    #[DataProvider('urlActions')]
    public function test_a_url_button_rejects_a_payload(ButtonAction $action): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Open form', $action, 'abc', 'https://example.com/form');
    }

    public function test_a_callback_button_rejects_a_url(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Yes', ButtonAction::Callback, 'abc', 'https://example.com/form');
    }

    #[DataProvider('nonCallbackActions')]
    public function test_keyboard_actions_reject_a_url(ButtonAction $action): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Button('Go', $action, url: 'https://example.com/form');
    }

    public function test_only_callback_url_and_web_app_buttons_are_inline(): void
    {
        $this->assertTrue(ButtonAction::Callback->isInline());
        $this->assertTrue(ButtonAction::OpenUrl->isInline());
        $this->assertTrue(ButtonAction::OpenWebApp->isInline());
        $this->assertFalse(ButtonAction::Reply->isInline());
        $this->assertFalse(ButtonAction::ShareContact->isInline());
        $this->assertFalse(ButtonAction::ShareLocation->isInline());
    }
}
