<?php

declare(strict_types=1);

namespace Fapost\Foundation\Messaging;

use InvalidArgumentException;

/**
 * One button of a {@see ButtonSet}, channel-neutral.
 *
 * A {@see ButtonAction::Callback} button carries an opaque `payload` of at most {@see self::MAX_PAYLOAD_BYTES}
 * bytes, the strictest limit of the channels known so far; a connector hands it back untouched when the button is
 * pressed. No other action carries a payload.
 *
 * A {@see ButtonAction::OpenUrl} or {@see ButtonAction::OpenWebApp} button carries the `https` address it opens in
 * `url` (since foundation 0.52); no other action carries a URL. The URL is a field of its own, never a payload.
 *
 * Since foundation 0.26, experimental.
 */
final readonly class Button
{
    public const int MAX_PAYLOAD_BYTES = 64;

    /**
     * @param  string  $label  text shown on the button
     * @param  ButtonAction  $action  what the press does
     * @param  string|null  $payload  opaque value returned on a press; required for, and only for, a callback button
     * @param  string|null  $url  absolute `https` address the press opens; required for, and only for, a URL or
     *                            web-app button (since foundation 0.52, experimental)
     *
     * @throws InvalidArgumentException when the label is empty, a callback button has no payload or one longer
     *                                  than {@see self::MAX_PAYLOAD_BYTES} bytes, another action carries a payload,
     *                                  a URL or web-app button has no absolute `https` URL, or another action
     *                                  carries a URL
     */
    public function __construct(
        public string $label,
        public ButtonAction $action = ButtonAction::Callback,
        public ?string $payload = null,
        public ?string $url = null,
    ) {
        if ('' === $label) {
            throw new InvalidArgumentException('A button needs a non-empty label.');
        }

        if ($action->opensUrl()) {
            self::assertHttpsUrl($action, $url);
        } elseif (null !== $url) {
            throw new InvalidArgumentException("A {$action->value} button carries no URL.");
        }

        if (ButtonAction::Callback !== $action) {
            if (null !== $payload) {
                throw new InvalidArgumentException("A {$action->value} button carries no payload.");
            }

            return;
        }

        if (null === $payload || '' === $payload) {
            throw new InvalidArgumentException('A callback button needs a non-empty payload.');
        }

        if (mb_strlen($payload, '8bit') > self::MAX_PAYLOAD_BYTES) {
            throw new InvalidArgumentException(
                'A callback button payload is at most ' . self::MAX_PAYLOAD_BYTES . ' bytes.'
            );
        }
    }

    /**
     * @return array{label: string, action: ButtonAction, payload: string|null, url: string|null}
     */
    public function __serialize(): array
    {
        return [
            'label'   => $this->label,
            'action'  => $this->action,
            'payload' => $this->payload,
            'url'     => $this->url,
        ];
    }

    /**
     * Restores a serialized button, including one serialized before foundation 0.52, which has no `url`.
     *
     * @param  array{label: string, action: ButtonAction, payload?: string|null, url?: string|null}  $data
     */
    public function __unserialize(array $data): void
    {
        $this->label   = $data['label'];
        $this->action  = $data['action'];
        $this->payload = $data['payload'] ?? null;
        $this->url     = $data['url'] ?? null;
    }

    /**
     * @throws InvalidArgumentException when the URL is missing, not absolute or not `https`
     */
    private static function assertHttpsUrl(ButtonAction $action, ?string $url): void
    {
        if (null === $url || '' === $url) {
            throw new InvalidArgumentException("A {$action->value} button needs a URL.");
        }

        $parts = parse_url($url);

        if (
            false === $parts
            || 'https' !== mb_strtolower($parts['scheme'] ?? '')
            || '' === ($parts['host'] ?? '')
        ) {
            throw new InvalidArgumentException("A {$action->value} button needs an absolute https URL.");
        }
    }
}
