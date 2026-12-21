<?php

declare(strict_types=1);

namespace Yiisoft\Bootstrap5;

use BackedEnum;
use InvalidArgumentException;
use Yiisoft\Html\Html;
use Yiisoft\Html\Tag\Button;
use Yiisoft\Html\Tag\Div;
use Yiisoft\Widget\Widget;

use function array_key_exists;
use function implode;

/**
 * Accordion renders an accordion bootstrap JavaScript component.
 *
 * For example:
 *
 * ```php
 * <?= Accordion::widget()
 *         ->items(
 *            AccordionItem::to('Accordion Item #1', 'This is the first item\'s accordion body.'),
 *            AccordionItem::to('Accordion Item #2', 'This is the second item\'s accordion body.'),
 *            AccordionItem::to('Accordion Item #3', 'This is the third item\'s accordion body.'),
 *        )
 * ?>
 * ```
 *
 * @link https://getbootstrap.com/docs/5.3/components/accordion/
 */
final class Accordion extends Widget
{
    private const CLASS_BODY = 'accordion-body';

    private const CLASS_COLLAPSE = 'accordion-collapse collapse';

    private const CLASS_HEADER = 'accordion-header';

    private const CLASS_ITEM = 'accordion-item';

    private const CLASS_TOGGLE = 'accordion-button';

    private const CLASS_TOGGLE_ACTIVE = 'collapsed';

    private const NAME = 'accordion';

    private bool $alwaysOpen = false;

    /** @var array<string, mixed> */
    private array $attributes = [];

    /** @var array<string, mixed> */
    private array $bodyAttributes = [];

    /** @var array<string, mixed> */
    private array $collapseAttributes = [];

    /** @var (BackedEnum|string|null)[] */
    private array $cssClasses = [];

    /** @var array<string, mixed> */
    private array $headerAttributes = [];

    private string $headerTag = 'h2';

    private bool|string $id = true;

    /** @var AccordionItem[] */
    private array $items = [];

    /** @var array<string, mixed> */
    private array $togglerAttributes = [];

    private ?string $togglerTag = null;

    /**
     * Adds a sets of attributes.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names. for example, `['id' => 'my-id']`.
     *
     * @return self A new instance with the specified attributes added.
     *
     * Example usage:
     * ```php
     * $accordion->addAttributes(['data-id' => '123']);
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
     * $accordion->addClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function addClass(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->cssClasses = [...$this->cssClasses, ...$class];

        return $new;
    }

    /**
     * Adds a CSS style.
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
     * $accordion->addCssStyle('color: red');
     *
     * // or
     * $accordion->addCssStyle(['color' => 'red', 'font-weight' => 'bold']);
     * ```
     */
    public function addCssStyle(array|string $style, bool $overwrite = true): self
    {
        $new = clone $this;
        Html::addCssStyle($new->attributes, $style, $overwrite);

        return $new;
    }

    /**
     * Adds toggler attribute value.
     *
     * @param string $name The attribute name.
     * @param mixed $value The attribute value.
     *
     * @return self A new instance with the specified attribute added.
     *
     * Example usage:
     * ```php
     * $accordion->addTogglerAttribute('data-id', '123');
     * ```
     */
    public function addTogglerAttribute(string $name, mixed $value): self
    {
        $new = clone $this;
        $new->togglerAttributes[$name] = $value;

        return $new;
    }

    /**
     * Adds one or more CSS classes to the existing toggler classes.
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
     * $accordion->addTogglerClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function addTogglerClass(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;

        foreach ($class as $item) {
            Html::addCssClass($new->togglerAttributes, $item);
        }

        return $new;
    }

    /**
     * Adds a toggler CSS style.
     *
     * @param array<string, string>|string $style The CSS style. If the value is an array, a space will separate the values.
     * for example, `['color' => 'red', 'font-weight' => 'bold']` will be rendered as `color: red; font-weight: bold;`.
     * If it is a string, it will be added as is, for example, `color: red`.
     * @param bool $overwrite Whether to overwrite existing styles with the same name. If `false`, the new value will be
     * appended to the existing one.
     *
     * @return self A new instance with the specified CSS style value added.
     *
     * Example usage:
     * ```php
     * $accordion->addTogglerCssStyle('color: red');
     *
     * // or
     * $accordion->addTogglerCssStyle(['color' => 'red', 'font-weight' => 'bold']);
     * ```
     */
    public function addTogglerCssStyle(array|string $style, bool $overwrite = true): self
    {
        $new = clone $this;
        Html::addCssStyle($new->togglerAttributes, $style, $overwrite);

        return $new;
    }

    /**
     * Adds a sets attribute value.
     *
     * @param string $name The attribute name.
     * @param mixed $value The attribute value.
     *
     * @return self A new instance with the specified attribute added.
     *
     * Example usage:
     * ```php
     * $accordion->attribute('data-id', '123');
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
     * $accordion->attributes(['data-id' => '123']);
     * ```
     */
    public function attributes(array $attributes): self
    {
        $new = clone $this;
        $new->attributes = $attributes;

        return $new;
    }

    /**
     * Sets whether it should always allow multiple items to be open simultaneously.
     *
     * @param bool $enabled Whether it should always be open.
     *
     * @return self A new instance with the updated alwaysOpen property.
     *
     * @see https://getbootstrap.com/docs/5.3/components/accordion/#always-open
     *
     * Example usage:
     * ```php
     * $accordion->alwaysOpen();
     * ```
     */
    public function alwaysOpen(bool $enabled = true): self
    {
        $new = clone $this;
        $new->alwaysOpen = $enabled;

        return $new;
    }

    /**
     * Sets the HTML attributes for the body section.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes for the body section.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     *
     * Example usage:
     * ```php
     * $accordion->bodyAttributes(['class' => 'my-class']);
     * ```
     */
    public function bodyAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->bodyAttributes = $attributes;

        return $new;
    }

    /**
     * Replaces all existing CSS classes with the specified one(s).
     *
     * Multiple classes can be added by passing them as separate arguments. `null` values are filtered out
     * automatically.
     *
     * @param BackedEnum|string|null ...$class One or more CSS class names to set. Pass `null` to skip setting a class.
     *
     * @return self A new instance with the specified CSS classes set.
     *
     * Example usage:
     * ```php
     * $accordion->class('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function class(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->cssClasses = $class;

        return $new;
    }

    /**
     * Sets the HTML attributes for the collapse section.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes for the collapse section.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     *
     * Example usage:
     * ```php
     * $accordion->collapseAttributes(['class' => 'my-class']);
     * ```
     */
    public function collapseAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->collapseAttributes = $attributes;

        return $new;
    }

    /**
     * Sets whether should use the flush style.
     *
     * @param bool $enabled Whether to apply the flush style.
     *
     * @return self A new instance with the updated CSS class for the flush style.
     *
     * @see https://getbootstrap.com/docs/5.3/components/accordion/#flush
     *
     * Example usage:
     * ```php
     * $accordion->flush();
     * ```
     */
    public function flush(bool $enabled = true): self
    {
        return $this->addClass($enabled ? 'accordion-flush' : null);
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
     * $accordion->headerAttributes(['class' => 'my-class']);
     * ```
     */
    public function headerAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->headerAttributes = $attributes;

        return $new;
    }

    /**
     * Sets the HTML tag to be used for the header section.
     *
     * @param string $tag The HTML tag name for the header section.
     *
     * @return self A new instance with the specified header tag.
     *
     * Example usage:
     * ```php
     * $accordion->headerTag('h3');
     * ```
     */
    public function headerTag(string $tag): self
    {
        $new = clone $this;
        $new->headerTag = $tag;

        return $new;
    }

    /**
     * Sets the ID.
     *
     * @param non-empty-string|false $id The ID of the component. If `true`, an ID will be generated automatically.
     *
     * @return self A new instance with the specified ID.
     *
     * Example usage:
     * ```php
     * $accordion->id('my-id');
     * ```
     */
    public function id(bool|string $id): self
    {
        $new = clone $this;
        $new->id = $id;

        return $new;
    }

    /**
     * Sets the items.
     *
     * @param AccordionItem ...$items The items.
     *
     * @return self A new instance with the specified items.
     *
     * Example usage:
     * ```php
     * $accordion->items(
     *     AccordionItem::to('Accordion Item #1', 'This is the first item\'s accordion body.'),
     *     AccordionItem::to('Accordion Item #2', 'This is the second item\'s accordion body.'),
     *     AccordionItem::to('Accordion Item #3', 'This is the third item\'s accordion body.'),
     * );
     * ```
     */
    public function items(AccordionItem ...$items): self
    {
        $new = clone $this;
        $new->items = $items;

        return $new;
    }

    /**
     * Sets the HTML attributes for the toggler.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified attributes for the toggler.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     *
     * Example usage:
     * ```php
     * $accordion->toggleAttributes(['class' => 'my-class']);
     * ```
     */
    public function togglerAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->togglerAttributes = $attributes;

        return $new;
    }

    /**
     * Sets the HTML tag to be used for the toggler.
     *
     * @param string $tag The HTML tag name for the toggler.
     *
     * @return self A new instance with the specified toggler tag.
     *
     * Example usage:
     * ```php
     * $accordion->toggleTag('button');
     * ```
     */
    public function togglerTag(string $tag): self
    {
        $new = clone $this;
        $new->togglerTag = $tag;

        return $new;
    }

    /**
     * Run the widget.
     *
     * @return string The HTML representation of the element.
     */
    public function render(): string
    {
        $attributes = $this->attributes;
        /** @var BackedEnum|string|null $classes */
        $classes = $attributes['class'] ?? null;

        unset($attributes['class']);

        if ($this->items === []) {
            return '';
        }

        $id = $this->getId();

        return (new Div())
            ->addAttributes($attributes)
            ->addClass(self::NAME, $classes, ...$this->cssClasses)
            ->addContent("\n", $this->renderItems($id), "\n")
            ->id($id)
            ->encode(false)
            ->render();
    }

    /**
     * Generates the ID.
     *
     * @throws InvalidArgumentException if the ID is an empty string or `false`.
     *
     * @return non-empty-string The generated ID.
     */
    private function getId(): string
    {
        /** @var non-empty-string */
        return match ($this->id) {
            true => $this->attributes['id'] ?? Html::generateId(self::NAME . '-'),
            '', false => throw new InvalidArgumentException('The "id" must be specified.'),
            default => $this->id,
        };
    }

    /**
     * Renders the body.
     *
     * @param AccordionItem $accordionItem The accordion item.
     * @param non-empty-string $parentId The ID of the parent element.
     * @param non-empty-string $collapseId The ID of the collapse element.
     *
     * @return string The HTML representation of the element.
     */
    private function renderBody(AccordionItem $accordionItem, string $parentId, string $collapseId): string
    {
        $bodyAttributes = $this->bodyAttributes;
        /** @var BackedEnum|string|null $classesBodyAttributes */
        $classesBodyAttributes = $bodyAttributes['class'] ?? null;

        $collapseAttributes = $this->collapseAttributes;
        /** @var BackedEnum|string|null $classesCollapseAttributes */
        $classesCollapseAttributes = $collapseAttributes['class'] ?? null;

        unset($bodyAttributes['class'], $collapseAttributes['class']);

        return (new Div())
            ->attribute('data-bs-parent', $this->alwaysOpen ? null : '#' . $parentId)
            ->addAttributes($collapseAttributes)
            ->addClass(self::CLASS_COLLAPSE, $accordionItem->isActive() ? 'show' : null, $classesCollapseAttributes)
            ->id($collapseId)
            ->addContent(
                "\n",
                (new Div())
                    ->addAttributes($bodyAttributes)
                    ->addClass(self::CLASS_BODY, $classesBodyAttributes)
                    ->addContent("\n", $accordionItem->getBody(), "\n")
                    ->encode(false)
                    ->render(),
                "\n",
            )
            ->encode(false)
            ->render();
    }

    /**
     * Renders the header.
     *
     * @param AccordionItem $accordionItem The accordion item.
     * @param non-empty-string $collapseId The ID of the collapse element.
     *
     * @throws InvalidArgumentException If the header tag is an empty string.
     *
     * @return string The HTML representation of the element.
     */
    private function renderHeader(AccordionItem $accordionItem, string $collapseId): string
    {
        $headerAttributes = $this->headerAttributes;
        /** @var BackedEnum|string|null $classesHeaderAttributes */
        $classesHeaderAttributes = $headerAttributes['class'] ?? null;

        unset($headerAttributes['class']);

        if ($this->headerTag === '') {
            throw new InvalidArgumentException('Header tag cannot be empty string.');
        }

        return Html::tag($this->headerTag)
            ->addAttributes($headerAttributes)
            ->addClass(self::CLASS_HEADER, $classesHeaderAttributes)
            ->addContent(
                "\n",
                $this->renderToggle($accordionItem->getHeader(), $collapseId, $accordionItem->isActive()),
                "\n",
            )
            ->encode(false)
            ->render();
    }

    /**
     * Renders the items.
     *
     * @param non-empty-string $parentId The ID of the parent element.
     *
     * @return string The HTML representation of the element.
     */
    private function renderItems(string $parentId): string
    {
        $items = [];

        foreach ($this->items as $item) {
            $items[] = $this->renderItem($item, $parentId);
        }

        return implode("\n", $items);
    }

    /**
     * Renders an accordion item.
     *
     * @param AccordionItem $accordionItem The accordion item.
     * @param non-empty-string $parentId The ID of the parent element.
     *
     * @return string The HTML representation of the element.
     */
    private function renderItem(AccordionItem $accordionItem, string $parentId): string
    {
        /** @var non-empty-string $collapseId */
        $collapseId = $accordionItem->getId();

        return (new Div())->addClass(self::CLASS_ITEM)
            ->addContent(
                "\n",
                $this->renderHeader($accordionItem, $collapseId),
                "\n",
                $this->renderBody($accordionItem, $parentId, $collapseId),
                "\n",
            )
            ->encode(false)
            ->render();
    }

    /**
     * Renders the toggler.
     *
     * @param string $header The header of the item.
     * @param non-empty-string $collapseId The ID of the collapse element.
     * @param bool $active Whether the item is active.
     *
     * @throws InvalidArgumentException If the toggler tag is an empty string.
     *
     * @return string The HTML representation of the element.
     */
    private function renderToggle(string $header, string $collapseId, bool $active): string
    {
        $togglerTag = match ($this->togglerTag) {
            null => Button::button(''),
            '' => throw new InvalidArgumentException('Toggler tag cannot be empty string.'),
            default => Html::tag($this->togglerTag),
        };

        $togglerAttributes = $this->togglerAttributes;
        /** @var BackedEnum|string|null $togglerClasses */
        $togglerClasses = $togglerAttributes['class'] ?? null;

        unset($togglerAttributes['class']);

        $togglerTag = $togglerTag
            ->addAttributes($togglerAttributes)
            ->addClass(self::CLASS_TOGGLE, $active === false ? self::CLASS_TOGGLE_ACTIVE : null, $togglerClasses)
            ->addContent("\n", $header, "\n")
            ->encode(false);

        if (array_key_exists('data-bs-toggle', $togglerAttributes) === false) {
            $togglerTag = $togglerTag->attribute('data-bs-toggle', 'collapse');
        }

        if (array_key_exists('data-bs-target', $togglerAttributes) === false) {
            $togglerTag = $togglerTag->attribute('data-bs-target', '#' . $collapseId);
        }

        if (array_key_exists('aria-expanded', $togglerAttributes) === false) {
            $togglerTag = $togglerTag->attribute('aria-expanded', $active ? 'true' : 'false');
        }

        if (array_key_exists('aria-controls', $togglerAttributes) === false) {
            $togglerTag = $togglerTag->attribute('aria-controls', $collapseId);
        }

        return $togglerTag->render();
    }
}
