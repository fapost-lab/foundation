<?php

declare(strict_types=1);

namespace Fapost\Foundation\Messaging;

use InvalidArgumentException;

/**
 * The buttons of one message as rows, channel-neutral. See {@see MessagePayload::$buttons}.
 *
 * A set holds either inline buttons only — callback, URL and web-app buttons, drawn under the message — or keyboard
 * buttons only — reply, contact and location buttons, drawn in place of the user's keyboard (see
 * {@see ButtonAction::isInline()}). A channel draws the two kinds in different places, so they never share one
 * message. Before foundation 0.52 the only inline action was a callback.
 *
 * Since foundation 0.26, experimental.
 */
final readonly class ButtonSet
{
    /** @var list<list<Button>> */
    public array $rows;

    /**
     * Rows and the buttons in each row are re-indexed, so a set built from keyed arrays still serialises as lists.
     *
     * @param  array<array-key, array<array-key, Button>>  $rows
     *
     * @throws InvalidArgumentException when there are no rows, a row is empty, an element is not a {@see Button},
     *                                  or inline buttons are mixed with keyboard buttons
     */
    public function __construct(array $rows)
    {
        if ([] === $rows) {
            throw new InvalidArgumentException('A button set needs at least one row.');
        }

        $inline     = 0;
        $total      = 0;
        $normalized = [];

        foreach ($rows as $row) {
            if (! is_array($row) || [] === $row) {
                throw new InvalidArgumentException('A button set row needs at least one button.');
            }

            $row = array_values($row);

            foreach ($row as $button) {
                if (! $button instanceof Button) {
                    throw new InvalidArgumentException('A button set holds only buttons.');
                }

                ++$total;

                if ($button->action->isInline()) {
                    ++$inline;
                }
            }

            $normalized[] = $row;
        }

        $this->rows = $normalized;

        if (0 !== $inline && $inline !== $total) {
            throw new InvalidArgumentException(
                'Inline buttons (callback, URL, web app) cannot be mixed with keyboard buttons (reply, contact, '
                . 'location) in one set.'
            );
        }
    }

    /**
     * Whether the set holds a callback button, whose press comes back to the bot as a `callback_query`.
     *
     * Before foundation 0.52 this also said whether the set is drawn under the message; use {@see self::isInline()}
     * for that, since a set of URL or web-app buttons is inline without expecting a callback.
     */
    public function expectsCallback(): bool
    {
        foreach ($this->rows as $row) {
            foreach ($row as $button) {
                if (ButtonAction::Callback === $button->action) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Whether the buttons are drawn under the message (callback, URL and web-app buttons), as opposed to in place of
     * the user's keyboard (reply, contact and location buttons).
     *
     * Since foundation 0.52, experimental.
     */
    public function isInline(): bool
    {
        return $this->rows[0][0]->action->isInline();
    }
}
