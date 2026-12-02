<?php

declare(strict_types=1);

namespace Fapost\Foundation\Messaging;

/**
 * What pressing a {@see Button} does, described by behaviour and not by where the channel draws it.
 *
 * A channel decides the placement (under the message, replacing the keyboard) and the wire format; the flow
 * only says what the press must achieve.
 *
 * Since foundation 0.26, experimental.
 */
enum ButtonAction: string
{
    /**
     * The press hands the button's payload back to the bot, and nothing appears in the chat.
     * The connector reports it as an incoming message of type `callback_query` whose `text` is the payload verbatim.
     */
    case Callback = 'callback';

    /**
     * The press sends the button's label to the bot as the user's own text message.
     */
    case Reply = 'reply';

    /**
     * The press sends the user's contact (phone number) to the bot.
     */
    case ShareContact = 'share_contact';

    /**
     * The press sends the user's location to the bot.
     */
    case ShareLocation = 'share_location';

    /**
     * The press opens the button's {@see Button::$url} in a browser. Nothing is reported to the bot.
     *
     * Since foundation 0.52, experimental.
     */
    case OpenUrl = 'open_url';

    /**
     * The press opens the button's {@see Button::$url} as a web app inside the messenger (a Telegram Mini App), on a
     * channel that declares {@see ChannelCapability::WebAppButtons}. The press itself produces no incoming message:
     * whatever the web app collects reaches the platform through the web app, not through the chat.
     *
     * Since foundation 0.52, experimental.
     */
    case OpenWebApp = 'open_web_app';

    /**
     * Whether a channel draws the button under the message it belongs to (callback, URL and web-app buttons), as
     * opposed to in place of the user's keyboard (reply, contact and location buttons). The two kinds never share
     * one {@see ButtonSet}.
     *
     * Since foundation 0.52, experimental.
     */
    public function isInline(): bool
    {
        return match ($this) {
            self::Callback, self::OpenUrl, self::OpenWebApp      => true,
            self::Reply, self::ShareContact, self::ShareLocation => false,
        };
    }

    /**
     * Whether the button carries a {@see Button::$url}.
     *
     * Since foundation 0.52, experimental.
     */
    public function opensUrl(): bool
    {
        return self::OpenUrl === $this || self::OpenWebApp === $this;
    }
}
