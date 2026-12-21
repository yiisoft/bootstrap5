<?php

declare(strict_types=1);

namespace Yiisoft\Bootstrap5;

use Stringable;
use InvalidArgumentException;

/**
 * DropdownItem represents a single item within a Bootstrap Dropdown menu.
 *
 * Supports multiple item types:
 * - Buttons: Button-style menu items.
 * - Dividers: Horizontal separators.
 * - Headers: Section headers.
 * - Links: Standard clickable menu items.
 * - Text: Plain text items.
 *
 * Example usage:
 * ```php
 * // Create a link item
 * DropdownItem::link('Profile', '/profile');
 *
 * // Create an active item
 * DropdownItem::link('Dashboard', '/dashboard', true);
 *
 * // Create a divider
 * DropdownItem::divider();
 *
 * // Create a header
 * DropdownItem::header('Section Title');
 * ```
 */
final class DropdownItem
{
    /**
     * Use {@see DropdownItem::button()} to create a new button instance.
     * Use {@see DropdownItem::divider()} to create a new divider instance.
     * Use {@see DropdownItem::header()} to create a new header instance.
     * Use {@see DropdownItem::link()} to create a new link instance.
     * Use {@see DropdownItem::text()} to create a new text instance.
     *
     * @param array<string, mixed> $attributes
     * @param array<string, mixed> $itemAttributes
     * @param non-empty-string $headerTag
     */
    private function __construct(
        private DropdownItemType $type,
        private string|Stringable $content,
        private string $url,
        private bool $active,
        private bool $disabled,
        private array $attributes,
        private array $itemAttributes,
        private string $headerTag,
        private bool $visible = true,
    ) {}

    /**
     * Creates a button-type dropdown item.
     *
     * @param string|Stringable $content The button content.
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param array<string, mixed> $itemAttributes The HTML attributes for the `<button>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @throws InvalidArgumentException When item is set as both active and disabled.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::button('Submit', active: true);
     * ```
     */
    public static function button(
        string|Stringable $content = '',
        array $attributes = [],
        array $itemAttributes = [],
        bool $visible = true,
    ): self {
        return new self(
            DropdownItemType::BUTTON,
            $content,
            '',
            false,
            false,
            $attributes,
            $itemAttributes,
            'h6',
            $visible,
        );
    }

    /**
     * Creates a divider dropdown item.
     *
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param array<string, mixed> $itemAttributes The HTML attributes for the `<hr>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::divider();
     * ```
     */
    public static function divider(array $attributes = [], array $itemAttributes = [], bool $visible = true): self
    {
        return new self(
            DropdownItemType::DIVIDER,
            '',
            '',
            false,
            false,
            $attributes,
            $itemAttributes,
            'h6',
            $visible,
        );
    }

    /**
     * Creates a header dropdown item.
     *
     * @param string|Stringable $content The header text.
     * @param string $headerTag The HTML tag to use (defaults to `h6`).
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param array<string, mixed> $itemAttributes The HTML attributes for the `<h6>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @throws InvalidArgumentException When header tag is empty.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::header('Section Title');
     * ```
     */
    public static function header(
        string|Stringable $content = '',
        string $headerTag = 'h6',
        array $attributes = [],
        array $itemAttributes = [],
        bool $visible = true,
    ): self {
        if ($headerTag === '') {
            throw new InvalidArgumentException('The header tag cannot be empty.');
        }

        return new self(
            DropdownItemType::HEADER,
            $content,
            '',
            false,
            false,
            $attributes,
            $itemAttributes,
            $headerTag,
            $visible,
        );
    }

    /**
     * Creates a link-type dropdown item.
     *
     * @param string|Stringable $content The link text.
     * @param string $url The URL (defaults to '#').
     * @param bool $active Whether the link is active.
     * @param bool $disabled Whether the link is disabled.
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param array<string, mixed> $itemAttributes The HTML attributes for the `<a>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @throws InvalidArgumentException When item is set as both active and disabled.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::link('Profile', '/profile');
     * ```
     */
    public static function link(
        string|Stringable $content = '',
        string $url = '#',
        bool $active = false,
        bool $disabled = false,
        array $attributes = [],
        array $itemAttributes = [],
        bool $visible = true,
    ): self {
        if ($active && $disabled) {
            throw new InvalidArgumentException('The dropdown item cannot be active and disabled at the same time.');
        }

        return new self(
            DropdownItemType::LINK,
            $content,
            $url,
            $active,
            $disabled,
            $attributes,
            $itemAttributes,
            'h6',
            $visible,
        );
    }

    /**
     * Creates a list with custom content dropdown item.
     *
     * @param string|Stringable $content The list content.
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::listContent('Simple list item');
     * ```
     */
    public static function listContent(string|Stringable $content = '', array $attributes = [], bool $visible = true): self
    {
        return new self(
            DropdownItemType::CUSTOM_CONTENT,
            $content,
            '',
            false,
            false,
            $attributes,
            [],
            'h6',
            $visible,
        );
    }

    /**
     * Creates a text dropdown item.
     *
     * @param string|Stringable $content The text content.
     * @param array<string, mixed> $attributes The HTML attributes for the `<li>` tag.
     * @param array<string, mixed> $itemAttributes The HTML attributes for the `<span>` tag.
     * @param bool $visible Whether the item is visible.
     *
     * @return self A new instance with the specified configuration.
     *
     * Example:
     * ```php
     * DropdownItem::text('Simple text item');
     * ```
     */
    public static function text(
        string|Stringable $content = '',
        array $attributes = [],
        array $itemAttributes = [],
        bool $visible = true,
    ): self {
        return new self(
            DropdownItemType::TEXT,
            $content,
            '',
            false,
            false,
            $attributes,
            $itemAttributes,
            'h6',
            $visible,
        );
    }

    /**
     * Sets the active state.
     *
     * @param bool $enabled Whether is active or not.
     *
     * @return self A new instance with the specified active state.
     */
    public function active(bool $enabled): self
    {
        if ($enabled && $this->disabled) {
            throw new InvalidArgumentException('The dropdown item cannot be active and disabled at the same time.');
        }

        $new = clone $this;
        $new->active = $enabled;

        return $new;
    }

    /**
     * Sets the HTML attributes.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     */
    public function attributes(array $attributes): self
    {
        $new = clone $this;
        $new->attributes = $attributes;

        return $new;
    }

    /**
     * Sets the disabled state.
     *
     * @param bool $enabled Whether is disabled or not.
     *
     * @return self A new instance with the specified disabled state.
     */
    public function disabled(bool $enabled): self
    {
        if ($enabled && $this->active) {
            throw new InvalidArgumentException('The dropdown item cannot be active and disabled at the same time.');
        }

        $new = clone $this;
        $new->disabled = $enabled;

        return $new;
    }

    /**
     * Sets the content.
     *
     * @param string|Stringable $content The content.
     *
     * @return self A new instance with the specified content.
     */
    public function content(string|Stringable $content): self
    {
        $new = clone $this;
        $new->content = $content;

        return $new;
    }

    /**
     * @return array<string, mixed> The HTML attributes for the `<li>` tag.
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * @return string|Stringable The content.
     */
    public function getContent(): string|Stringable
    {
        return $this->content;
    }

    /**
     * @return non-empty-string The header tag.
     */
    public function getHeaderTag(): string
    {
        return $this->headerTag;
    }

    /**
     * @return array<string, mixed> The HTML attributes for the item.
     */
    public function getItemAttributes(): array
    {
        return $this->itemAttributes;
    }

    /**
     * @return string The URL.
     */
    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * @return DropdownItemType The type.
     */
    public function getType(): DropdownItemType
    {
        return $this->type;
    }

    /**
     * Sets the header tag.
     *
     * @param string $tag The header tag.
     *
     * @return self A new instance with the specified header tag.
     */
    public function headerTag(string $tag): self
    {
        if ($tag === '') {
            throw new InvalidArgumentException('The header tag cannot be empty.');
        }

        $new = clone $this;
        $new->headerTag = $tag;

        return $new;
    }

    /**
     * @return bool Whether the item is active.
     */
    public function isActive(): bool
    {
        return $this->active;
    }

    /**
     * @return bool Whether the item is disabled.
     */
    public function isDisabled(): bool
    {
        return $this->disabled;
    }

    /**
     * Sets the HTML attributes for the item.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes for the item.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     */
    public function itemAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->itemAttributes = $attributes;

        return $new;
    }

    /**
     * Sets the type.
     *
     * @param DropdownItemType $type The type.
     *
     * @return self A new instance with the specified type.
     */
    public function type(DropdownItemType $type): self
    {
        $new = clone $this;
        $new->type = $type;

        return $new;
    }

    /**
     * Sets the URL.
     *
     * @param string $url The URL.
     *
     * @return self A new instance with the specified URL.
     */
    public function url(string $url): self
    {
        $new = clone $this;
        $new->url = $url;

        return $new;
    }

    /**
     * Sets the visibility of the dropdown item.
     *
     * @param bool $enabled Whether the dropdown item is visible.
     *
     * @return self A new instance with the specified visibility.
     */
    public function visible(bool $enabled): self
    {
        $new = clone $this;
        $new->visible = $enabled;

        return $new;
    }

    /**
     * @return bool Whether the item is visible.
     */
    public function isVisible(): bool
    {
        return $this->visible;
    }
}
