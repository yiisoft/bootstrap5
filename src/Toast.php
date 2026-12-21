<?php

declare(strict_types=1);

namespace Yiisoft\Bootstrap5;

use BackedEnum;
use Stringable;
use Yiisoft\Html\Html;
use Yiisoft\Html\Tag\Button;
use Yiisoft\Html\Tag\Div;
use Yiisoft\Html\Tag\Img;
use Yiisoft\Html\Tag\Small;
use Yiisoft\Html\Tag\Strong;
use Yiisoft\Widget\Widget;

use function array_key_exists;
use function implode;
use function is_string;
use function preg_replace;

/**
 * Toasts renders a toast bootstrap widget.
 *
 * For example,
 *
 * ```php
 * echo Toast::widget()
 *     ->body('Hello, world! This is a toast message.')
 *     ->image('https://example.com/150', 'Bootstrap5', ['class' => 'rounded me-2'])
 *     ->time('11 minutes ago')
 *     ->title('Bootstrap')
 *     ->render();
 * ```
 *
 * @see https://getbootstrap.com/docs/5.0/components/toasts/
 */
final class Toast extends Widget
{
    private const CLASS_CLOSE_BUTTON = 'btn-close';

    private const NAME = 'toast';

    private const TOAST_BODY = 'toast-body';

    private const TOAST_CONTAINER = 'toast-container position-fixed bottom-0 end-0 p-3';

    private const TOAST_HEADER = 'toast-header';

    private const TOAST_TITLE_HEADER = 'me-auto';

    /** @var array<string, mixed> */
    private array $attributes = [];

    private string $body = '';

    private string|Stringable $closeButton = '';

    /** @var array<string, mixed> */
    private array $closeButtonAttributes = [];

    private string $content = '';

    /** @var (BackedEnum|string|null)[] */
    private array $cssClasses = [];

    private bool $container = false;

    /** @var array<string, mixed> */
    private array $headerAttributes = [];

    private bool|string $id = true;

    private string $image = '';

    private string $time = '';

    private string $title = '';

    private string $triggerButton = '';

    /**
     * Adds a set of attributes.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names. for example, `['id' => 'my-id']`.
     *
     * @return self A new instance with the specified attributes added.
     *
     * Example usage:
     * ```php
     * $toast->addAttributes(['data-id' => '123']);
     * ```
     */
    public function addAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->attributes = [...$this->attributes, ...$attributes];

        return $new;
    }

    /**
     * Adds one or more CSS classes to the existing classes.
     *
     * @param BackedEnum|string|null ...$class One or more CSS class names to add. Pass `null` to skip adding a class.
     *
     * @return self A new instance with the specified CSS classes added to existing ones.
     *
     * @link https://html.spec.whatwg.org/#classes
     *
     * Example usage:
     * ```php
     * $toast->addClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function addClass(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->cssClasses = [...$this->cssClasses, ...$class];

        return $new;
    }

    /**
     * Adds close button attribute value.
     *
     * @param string $name The attribute name.
     * @param mixed $value The attribute value.
     *
     * @return self A new instance with the specified attribute added.
     *
     * Example usage:
     * ```php
     * $toast->addCloseButtonAttribute('data-id', '123');
     * ```
     */
    public function addCloseButtonAttribute(string $name, mixed $value): self
    {
        $new = clone $this;
        $new->closeButtonAttributes[$name] = $value;

        return $new;
    }

    /**
     * Adds one or more CSS classes to the existing close button classes.
     *
     * Multiple classes can be added by passing them as separate arguments. `null` values are filtered out
     * automatically.
     *
     * @param BackedEnum|string|null ...$class One or more CSS class names to add. Pass `null` to skip adding a class.
     *
     * @return self A new instance with the specified CSS classes added to existing ones.
     *
     * @link https://html.spec.whatwg.org/#classes
     *
     * Example usage:
     * ```php
     * $toast->addCloseButtonClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function addCloseButtonClass(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;

        foreach ($class as $item) {
            Html::addCssClass($new->closeButtonAttributes, $item);
        }

        return $new;
    }

    /**
     * Adds a close button CSS style.
     *
     * @param array<string, string>|string $style The CSS style. If the value is an array, a space will separate the values.
     * For example, `['color' => 'red', 'font-weight' => 'bold']` will be rendered as `color: red; font-weight: bold;`.
     * If it is a string, it will be added as is, for example, `color: red`.
     * @param bool $overwrite Whether to overwrite existing styles with the same name. If `false`, the new value will be
     * appended to the existing one.
     *
     * @return self A new instance with the specified CSS style value added.
     *
     * Example usage:
     * ```php
     * $alert->addCloseButtonCssStyle('color: red');
     *
     * // or
     * $toast->addCloseButtonCssStyle(['color' => 'red', 'font-weight' => 'bold']);
     * ```
     */
    public function addCloseButtonCssStyle(array|string $style, bool $overwrite = true): self
    {
        $new = clone $this;
        Html::addCssStyle($new->closeButtonAttributes, $style, $overwrite);

        return $new;
    }

    /**
     * Adds a CSS style.
     *
     * @param array<string, string>|string $style The CSS style. If the value is an array, the values will be separated by a space.
     * e.g., `['color' => 'red', 'font-weight' => 'bold']` will be rendered as `color: red; font-weight: bold;`.
     * If it is a string, it will be added as is. For example, `color: red`.
     * @param bool $overwrite Whether to overwrite existing styles with the same name. If `false`, the new value will be
     * appended to the existing one.
     *
     * @return self A new instance with the specified CSS style value added.
     *
     * Example usage:
     * ```php
     * $toast->addCssStyle('color: red');
     *
     * // or
     * $toast->addCssStyle(['color' => 'red', 'font-weight' => 'bold']);
     * ```
     */
    public function addCssStyle(array|string $style, bool $overwrite = true): self
    {
        $new = clone $this;
        Html::addCssStyle($new->attributes, $style, $overwrite);

        return $new;
    }

    /**
     * Sets attribute value.
     *
     * @param string $name The attribute name.
     * @param mixed $value The attribute value.
     *
     * @return self A new instance with the specified attribute set.
     *
     * Example usage:
     * ```php
     * $toast->attribute('data-id', '123');
     * ```
     */
    public function attribute(string $name, mixed $value): self
    {
        $new = clone $this;
        $new->attributes[$name] = $value;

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
     *
     * Example usage:
     * ```php
     * $toast->attributes(['data-id' => '123']);
     * ```
     */
    public function attributes(array $attributes): self
    {
        $new = clone $this;
        $new->attributes = $attributes;

        return $new;
    }

    /**
     * Sets the body content.
     *
     * @param string|Stringable $content The body content. If a string, it will be wrapped in a `<div>` tag.
     * @param array<string, mixed> $attributes Additional HTML attributes for the `<div>` tag. Used only when $content is a string.
     * @param BackedEnum|string|null ...$class CSS class names to add to the `<div>` tag. Pass `null` to skip adding a
     * class.
     *
     * @return self A new instance with the specified body content.
     *
     * Example usage:
     * ```php
     * // Basic usage
     * $toast->body('Hello, world! This is a toast message.');
     *
     * // With additional attributes
     * $toast->body('Custom toast message', ['data-id' => '123']);
     *
     * // With additional classes
     * $toast->body('Custom toast message', [], 'text-primary', 'p-4');
     *
     * // Using a Stringable object (pre-rendered HTML)
     * $toast->body($customBodyHtml);
     * ```
     *
     * @see https://getbootstrap.com/docs/5.3/components/toasts/#basic
     */
    public function body(string|Stringable $content, array $attributes = [], BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->body = is_string($content)
            ? (new Div())
                ->addAttributes($attributes)
                ->addClass(
                    self::TOAST_BODY,
                    ...$class,
                )
                ->content(
                    "\n",
                    $content,
                    "\n",
                )
                ->render()
            : (string) $content;

        return $new;
    }

    /**
     * Replaces all existing CSS classes with the specified one(s).
     *
     * @param BackedEnum|string|null ...$class One or more CSS class names to set. Pass `null` to skip setting a class.
     *
     * @return self A new instance with the specified CSS classes set.
     *
     * Example usage:
     * ```php
     * $toast->class('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function class(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->cssClasses = $class;

        return $new;
    }

    /**
     * Sets the close button for the header section.
     *
     * @param string|Stringable $content The close button. If empty, a default close button will be rendered.
     * If provided, this content will be used instead of the default button.
     *
     * @return self A new instance with the specified close button for the header section.
     *
     * Example usage:
     * ```php
     * // Use default close button
     * $toast->closeButton();
     *
     * // Label for the close button
     * $toast->closeButton('Close');
     *
     * // Custom close button content
     * $toast->closeButton('<span class="custom-close">&times;</span>');
     *
     * // Using a Stringable object
     * $toast->closeButton($customButtonHtml);
     * ```
     */
    public function closeButton(string|Stringable $content = ''): self
    {
        $new = clone $this;
        $new->closeButton = $content;

        return $new;
    }

    /**
     * Whether to render container `<div>` tag.
     *
     * @param bool $enabled Whether to render container `<div>` tag. By default, the widget will be rendered in a
     * container `<div>` tag. If set to `false`, the container will not be rendered.
     *
     * @return self A new instance with the specified container setting.
     *
     * Example usage:
     * ```php
     * $toast->container(false);
     * ```
     */
    public function container(bool $enabled): self
    {
        $new = clone $this;
        $new->container = $enabled;

        return $new;
    }

    /**
     * Sets custom content.
     *
     * @param string|Stringable ...$content The custom content to display. This will replace all standard content
     * rendering. Multiple parameters will be joined with newlines.
     *
     * @return self A new instance with the specified custom content.
     *
     * Example usage:
     * ```php
     * // Using a string
     * $toast->content('<div class="custom-toast">My custom toast implementation</div>');
     *
     * // Using multiple strings
     * $toast->content(
     *     '<div class="header">',
     *     'Toast Header', '</div>',
     *     '<div class="body">',
     *     'Toast Body',
     *     '</div>',
     * );
     *
     * // Using a Stringable object
     * $toast->content($customToastHtml);
     * ```
     */
    public function content(string|Stringable ...$content): self
    {
        $new = clone $this;
        $new->content = implode("\n", $content);

        return $new;
    }

    /**
     * Sets the HTML attributes for the header section.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes for the header section.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     *
     * Example usage:
     * ```php
     * $toast->headerAttributes(['class' => 'my-class']);
     * ```
     */
    public function headerAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->headerAttributes = $attributes;

        return $new;
    }

    /**
     * Sets the ID.
     *
     * @param bool|string $id The ID of the component. If `true`, an ID will be generated automatically.
     *
     * @return self A new instance with the specified ID.
     *
     * Example usage:
     * ```php
     * $toast->id('my-id');
     * ```
     */
    public function id(bool|string $id): self
    {
        $new = clone $this;
        $new->id = $id;

        return $new;
    }

    /**
     * Sets the image for the header section.
     *
     * @param string|Stringable $content The image content. If a string, it will be treated as the URL for the image
     * source. If a Stringable object, it will be treated as the HTML content for the image.
     * @param string $alt The alt attribute for the `<img>` tag. Used only when $content is a string.
     * @param array<string, mixed> $attributes Additional HTML attributes for the `<img>` tag. Used only when $content is a string.
     *
     * @return self A new instance with the specified image for the header section.
     *
     * Example usage:
     * ```php
     * // Using a URL
     * $toast->image('path/to/image.jpg', 'Bootstrap logo', ['class' => 'rounded me-2']);
     *
     * // Using a Stringable object
     * $toast->image($customImageHtml);
     * ```
     */
    public function image(string|Stringable $content, string $alt = '', array $attributes = []): self
    {
        $new = clone $this;
        $new->image = is_string($content)
            ? (new Img())->addAttributes($attributes)->alt($alt)->src($content)->render()
            : (string) $content;

        return $new;
    }

    /**
     * Sets the time display for the header section.
     *
     * @param string|Stringable $content The time content. If a string, it will be wrapped in a `<small>` tag.
     * @param array<string, mixed> $attributes Additional HTML attributes for the `<small>` tag. Used only when $content is a string.
     * @param BackedEnum|string|null ...$class CSS class names to add to the `<small>` tag. Pass `null` to skip adding a
     * class.
     *
     * @return self A new instance with the specified time display for the header section.
     *
     * Example usage:
     * ```php
     * // Basic usage
     * $toast->time('11 minutes ago');
     *
     * // With additional classes
     * $toast->time('11 minutes ago', [], 'text-body-secondary');
     *
     * // With attributes
     * $toast->time('11 minutes ago', ['data-id' => '123']);
     *
     * // Using a Stringable object
     * $toast->time($customTimeHtml);
     * ```
     */
    public function time(string|Stringable $content, array $attributes = [], BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->time = is_string($content)
            ? (new Small())->addAttributes($attributes)->addClass(...$class)->content($content)->render()
            : (string) $content;

        return $new;
    }

    /**
     * Sets the title for the header section.
     *
     * @param string|Stringable $content The title content. If a string, it will be wrapped in a `<strong>` tag.
     * @param array<string, mixed> $attributes Additional HTML attributes for the `<strong>` tag. Used only when $content is a string.
     * @param BackedEnum|string|null ...$class CSS class names to add to the `<strong>` tag. Pass `null` to skip adding
     * a class.
     *
     * @return self A new instance with the specified title for the header section.
     *
     * Example usage:
     * ```php
     * // Basic usage
     * $toast->title('Bootstrap');
     *
     * // With additional classes
     * $toast->title('Bootstrap', [], 'text-primary');
     *
     * // With attributes
     * $toast->title('Bootstrap', ['data-id' => '123']);
     *
     * // Using a Stringable object
     * $toast->title($customTitleHtml);
     * ```
     */
    public function title(string|Stringable $content, array $attributes = [], BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->title = is_string($content)
            ? (new Strong())
                ->addAttributes($attributes)
                ->addClass(
                    self::TOAST_TITLE_HEADER,
                    ...$class,
                )
                ->content($content)
                ->render()
            : (string) $content;

        return $new;
    }

    /**
     * Sets the trigger button for displaying the toast.
     *
     * @param string|Stringable $content The content of the trigger button.
     * @param array<string, mixed> $attributes The HTML attributes for the trigger button.
     *
     * @return self A new instance with the specified trigger button for displaying the toast.
     *
     * Example usage:
     * ```php
     * $toast->triggerButton('Show notification');
     * ```
     */
    public function triggerButton(string|Stringable $content = 'Show live toast', array $attributes = []): self
    {
        if (is_string($content)) {
            /** @var BackedEnum|string|null $classes */
            $classes = $attributes['class'] ?? 'btn btn-primary';

            unset($attributes['class']);

            $content = Button::button($content)->addAttributes($attributes)->addClass($classes)->render();
        }

        $new = clone $this;
        $new->triggerButton = $content !== '' ? $content . "\n" : '';

        return $new->container(true);
    }

    /**
     * Run the widget.
     *
     * @return string The HTML representation of the element.
     */
    public function render(): string
    {
        if ($this->body === '' && $this->content === '') {
            return '';
        }

        return match ($this->container) {
            true => $this->triggerButton . (new Div())
                ->addClass(self::TOAST_CONTAINER)
                ->content(
                    "\n",
                    $this->renderToast(),
                    "\n",
                )
                ->encode(false)
                ->render(),
            default => $this->renderToast(),
        };
    }

    /**
     * Generates the ID.
     *
     * @return non-empty-string|null The generated ID.
     */
    private function getId(): ?string
    {
        /** @var non-empty-string|null */
        return match ($this->id) {
            true => $this->attributes['id'] ?? Html::generateId(self::NAME . '-'),
            '', false => null,
            default => $this->id,
        };
    }

    /**
     * Renders the close button for the header section.
     *
     * @return string The HTML representation of the element.
     */
    private function renderCloseButton(): string
    {
        $closeButtonAttributes = $this->closeButtonAttributes;
        /** @var BackedEnum|string|null $closeButtonClasses */
        $closeButtonClasses = $closeButtonAttributes['class'] ?? null;

        $closeButtonTag = (new Button())
            ->addAttributes($closeButtonAttributes)
            ->addClass(self::CLASS_CLOSE_BUTTON, $closeButtonClasses)
            ->content($this->closeButton)
            ->type('button');

        if (array_key_exists('data-bs-dismiss', $closeButtonAttributes) === false) {
            $closeButtonTag = $closeButtonTag->attribute('data-bs-dismiss', self::NAME);
        }

        if (array_key_exists('aria-label', $closeButtonAttributes) === false) {
            $closeButtonTag = $closeButtonTag->attribute('aria-label', 'Close');
        }

        return $closeButtonTag->render();
    }

    /**
     * Render the header.
     *
     * @return string The HTML representation of the element.
     */
    private function renderHeader(): string
    {
        $content = [];
        $headerAttributes = $this->headerAttributes;
        /** @var BackedEnum|string|null $headerClasses */
        $headerClasses = $headerAttributes['class'] ?? null;

        unset($headerAttributes['class']);

        if ($this->image !== '') {
            $content[] = $this->image;
        }

        if ($this->title !== '') {
            $content[] = $this->title;
        }

        if ($this->time !== '') {
            $content[] = $this->time;
        }

        if ($content === []) {
            return '';
        }

        return (new Div())
            ->addAttributes($headerAttributes)
            ->addClass(
                self::TOAST_HEADER,
                $headerClasses,
            )
            ->addContent(
                "\n",
                implode("\n", $content),
                "\n",
            )
            ->addContent(
                is_string($this->closeButton) ? $this->renderCloseButton() : $this->closeButton,
                "\n",
            )
            ->encode(false)
            ->render();
    }

    /**
     * Renders the toast.
     *
     * @return string The HTML representation of the element.
     */
    private function renderToast(): string
    {
        $attributes = $this->attributes;
        /** @var BackedEnum|string|null $classes */
        $classes = $attributes['class'] ?? null;

        unset($attributes['class']);

        $content = $this->content === ''
            ? "\n" . $this->renderHeader() . "\n" . $this->body . "\n"
            : "\n" . $this->content . "\n";

        $content = preg_replace("/\n{2}/", "\n", $content) ?? '';

        return (new Div())
            ->addAttributes($attributes)
            ->addClass(
                self::NAME,
                ...$this->cssClasses,
            )
            ->addClass($classes)
            ->attribute('role', 'alert')
            ->attribute('aria-live', 'assertive')
            ->attribute('aria-atomic', 'true')
            ->content($content)
            ->encode(false)
            ->id($this->getId())
            ->render();
    }
}
