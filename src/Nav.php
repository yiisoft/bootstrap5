<?php

declare(strict_types=1);

namespace Yiisoft\Bootstrap5;

use BackedEnum;
use RuntimeException;
use Stringable;
use Yiisoft\Html\Html;
use Yiisoft\Html\Tag\A;
use Yiisoft\Html\Tag\Button;
use Yiisoft\Html\Tag\Div;
use Yiisoft\Html\Tag\Li;
use Yiisoft\Html\Tag\Ul;
use Yiisoft\Widget\Widget;

use function in_array;
use function implode;
use function sprintf;

/**
 * Nav renders a Bootstrap navigation component.
 *
 * For example:
 *
 * ```php
 * // Basic navigation
 * <?= Nav::widget()
 *         ->items(
 *             NavLink::to('Home', '#', active: true),
 *             NavLink::to('Link', '#'),
 *             NavLink::to('Disabled', '#', disabled: true),
 *         )
 * ?>
 *
 * // Tabs navigation
 * <?= Nav::widget()
 *         ->items(
 *             NavLink::tab('Tab 1', 'Content 1', active: true),
 *             NavLink::tab('Tab 2', 'Content 2'),
 *             NavLink::tab('Tab 3', 'Content 3', disabled: true),
 *         )
 *         ->styles(NavStyle::TABS)
 *         ->withFade()
 * ?>
 * ```
 */
final class Nav extends Widget
{
    private const NAME = 'nav';

    private const NAV_ITEM_CLASS = 'nav-item';

    private const NAV_ITEM_DROPDOWN_CLASS = 'nav-item dropdown';

    private const NAV_LINK_ACTIVE_CLASS = 'active';

    private const NAV_LINK_CLASS = 'nav-link';

    private const NAV_LINK_DISABLED_CLASS = 'disabled';

    private bool $activateItems = true;

    private bool $activateParents = false;

    /** @var array<string, mixed> */
    private array $attributes = [];

    /** @var (BackedEnum|string|null)[] */
    private array $cssClasses = [];

    private string $currentPath = '';

    /** @var (BackedEnum|string|null)[] */
    private array $dropdownCssClasses = [self::NAV_ITEM_DROPDOWN_CLASS];

    private bool $fade = true;

    private bool|string $id = false;

    /** @var (Dropdown|NavLink)[] */
    private array $items = [];

    /** @var array<string, mixed> */
    private array $paneAttributes = [];

    /** @var (NavLayout|NavStyle|null)[] */
    private array $styleClasses = [];

    private string $tag = '';

    /**
     * Whether to activate items by matching the currentPath with the `url` option in the nav items.
     *
     * @param bool $enabled Whether to activate items. Defaults to `true`.
     *
     * @return self A new instance with the specified activated items value.
     *
     * Example usage:
     * ```php
     * $nav->activateItems(false);
     * ```
     */
    public function activateItems(bool $enabled): self
    {
        $new = clone $this;
        $new->activateItems = $enabled;

        return $new;
    }

    /**
     * Whether to activate the parent dropdown item when one of its child items is active.
     *
     * When set to `true`, if a dropdown item's URL matches {@see currentPath}, the dropdown toggle (parent) will also
     * receive the `active` CSS class.
     *
     * @param bool $enabled Whether to activate parent items. Defaults to `false`.
     *
     * @return self A new instance with the specified activate parents value.
     *
     * Example usage:
     * ```php
     * $nav->activateParents(true);
     * ```
     */
    public function activateParents(bool $enabled): self
    {
        $new = clone $this;
        $new->activateParents = $enabled;

        return $new;
    }

    /**
     * Adds a set of attributes.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names. for example, `['id' => 'my-id']`.
     *
     * @return self A new instance with the specified attributes added.
     *
     * Example usage:
     * ```php
     * $nav->addAttributes(['data-id' => '123']);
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
     * $nav->addClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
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
     * $nav->addCssStyle('color: red');
     *
     * // or
     * $nav->addCssStyle(['color' => 'red', 'font-weight' => 'bold']);
     * ```
     */
    public function addCssStyle(array|string $style, bool $overwrite = true): self
    {
        $new = clone $this;
        Html::addCssStyle($new->attributes, $style, $overwrite);

        return $new;
    }

    /**
     * Adds one or more CSS classes to the existing classes for dropdown.
     *
     * Multiple classes can be added by passing them as separate arguments. `null` values are filtered out
     * automatically.
     *
     * @param BackedEnum|string|null ...$class One or more CSS class names to add. Pass `null` to skip adding a class.
     *
     * @return self A new instance with the specified CSS classes added to existing ones for dropdown.
     *
     * @link https://html.spec.whatwg.org/#classes
     *
     * Example usage:
     * ```php
     * $nav->addDropdownClass('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function addDropdownClass(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->dropdownCssClasses = [...$this->dropdownCssClasses, ...$class];

        return $new;
    }

    /**
     * Sets attribute value.
     *
     * @param string $name The attribute name.
     * @param mixed $value The attribute value.
     *
     * @return self A new instance with the specified attribute added.
     *
     * Example usage:
     * ```php
     * $nav->attribute('data-id', '123');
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
     * $nav->attributes(['data-id' => '123']);
     * ```
     */
    public function attributes(array $attributes): self
    {
        $new = clone $this;
        $new->attributes = $attributes;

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
     * $nav->class('custom-class', null, 'another-class', BackGroundColor::PRIMARY);
     * ```
     */
    public function class(BackedEnum|string|null ...$class): self
    {
        $new = clone $this;
        $new->cssClasses = $class;

        return $new;
    }

    /**
     * The currentPath to be used to check the active state of the nav items.
     *
     * @param string $path The current path to be used to check the active state of the nav items.
     *
     * @return self A new instance with the specified current path.
     *
     * Example usage:
     * ```php
     * $nav->currentPath('/current/path');
     * ```
     */
    public function currentPath(string $path): self
    {
        $new = clone $this;
        $new->currentPath = $path;

        return $new;
    }

    /**
     * Whether to fade the navigation items when toggling between them.
     *
     * @param bool $enabled Whether to fade the navigation items when toggling between them.
     *
     * @return self A new instance with the specified fade value.
     *
     * Example usage:
     * ```php
     * $nav->fade(true);
     * ```
     */
    public function fade(bool $enabled): self
    {
        if ($enabled && $this->isTabsOrPills() === false) {
            throw new RuntimeException('Fade effect can only be used with tabs or pills.');
        }

        $new = clone $this;
        $new->fade = $enabled;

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
     * $nav->id('my-id');
     * ```
     */
    public function id(bool|string $id): self
    {
        $new = clone $this;
        $new->id = $id;

        return $new;
    }

    /**
     * List of links to appear in the nav. If this property is empty, the widget will not render anything.
     *
     * @param Dropdown|NavLink ...$items The links to appear in the nav.
     *
     * @return self A new instance with the specified links to appear in the nav.
     *
     * Example usage:
     * ```php
     * $nav->items(
     *     NavLink::to('Home', '#'),
     *     NavLink::to('Link', '#'),
     *     NavLink::to('Disabled', '#', disabled: true),
     * );
     * ```
     */
    public function items(Dropdown|NavLink ...$items): self
    {
        $new = clone $this;
        $new->items = $items;

        return $new;
    }

    /**
     * Sets the HTML attributes for the content panes.
     *
     * @param array<string, mixed> $attributes Attribute values indexed by attribute names.
     *
     * @return self A new instance with the specified pane attributes.
     *
     * @see {\Yiisoft\Html\Html::renderTagAttributes()} for details on how attributes are being rendered.
     *
     * Example usage:
     * ```php
     * $nav->paneAttributes(['class' => 'tab-pane']);
     * ```
     */
    public function paneAttributes(array $attributes): self
    {
        $new = clone $this;
        $new->paneAttributes = $attributes;

        return $new;
    }

    /**
     * Change the style of `.navs` component with modifiers and utilities. Mix and match as needed, or build your own.
     *
     * Multiple classes can be added by passing them as separate arguments. `null` values are filtered out
     * automatically.
     *
     * @param NavLayout|NavStyle|null ...$styles One or more CSS style class names to add. Pass `null` to skip adding a
     * class.
     *
     * @return self A new instance with the specified CSS style classes added.
     *
     * Example usage:
     * ```php
     * $nav->styles(NavStyle::TABS);
     * ```
     */
    public function styles(NavLayout|NavStyle|null ...$styles): self
    {
        $new = clone $this;
        $new->styleClasses = [...$this->styleClasses, ...$styles];

        return $new;
    }

    /**
     * Set the tag name for the nav component.
     *
     * @param string|Stringable $tag The tag name for the nav component.
     *
     * @return self A new instance with the specified tag name.
     *
     * Example usage:
     * ```php
     * $nav->tag('div');
     * ```
     */
    public function tag(string|Stringable $tag): self
    {
        $new = clone $this;
        $new->tag = (string) $tag;

        return $new;
    }

    /**
     * Run the nav widget.
     *
     * @return string The HTML representation of the element.
     */
    public function render(): string
    {
        if ($this->items === []) {
            return '';
        }

        $attributes = $this->attributes;
        /** @var BackedEnum|string|null $classes */
        $classes = $attributes['class'] ?? null;
        $tabContent = '';

        /** @var non-empty-string|null $id */
        $id = match ($this->id) {
            true => $attributes['id'] ?? Html::generateId(self::NAME . '-'),
            '', false => null,
            default => $this->id,
        };

        unset($attributes['class'], $attributes['id']);

        if (in_array(NavStyle::NAVBAR, $this->styleClasses, true)) {
            Html::addCssClass($attributes, [...$this->styleClasses, ...$this->cssClasses, $classes]);
        } else {
            Html::addCssClass($attributes, [self::NAME, ...$this->styleClasses, ...$this->cssClasses, $classes]);
        }

        if ($this->isTabsOrPills()) {
            $tabContent = $this->renderTabContent();
        }

        if ($tabContent !== '') {
            $attributes['role'] = 'tablist';
        }

        $html = $this->tag === ''
            ? (new Ul())->addAttributes($attributes)->id($id)->items(...$this->renderItems())->render()
            : Html::tag($this->tag)
                ->addAttributes($attributes)
                ->addContent("\n", implode("\n", $this->createLinks()), "\n")
                ->encode(false)
                ->render();

        return $html . $tabContent;
    }

    /**
     * Create a link or button for the navigation component.
     *
     * @param NavLink $item The link or button to be created.
     *
     * @return A|Button The link or button for the navigation component.
     */
    private function createLink(NavLink $item): A|Button
    {
        $attributes = $item->getUrlAttributes();
        $tag = (new A())->href($item->getUrl());

        Html::addCssClass($attributes, [self::NAV_LINK_CLASS]);

        if ($this->isItemActive($item)) {
            Html::addCssClass($attributes, [self::NAV_LINK_ACTIVE_CLASS]);

            if ($item->hasContent() === false) {
                $attributes['aria-current'] = 'page';
            }
        }

        if ($item->isDisabled()) {
            Html::addCssClass($attributes, [self::NAV_LINK_DISABLED_CLASS]);
            $attributes['aria-disabled'] = 'true';
        }

        if ($item->hasContent()) {
            $tag = (new Button())->type('button');
            $paneId = $item->getId();

            $attributes['id'] = $paneId;
            $attributes['data-bs-toggle'] = in_array(NavStyle::TABS, $this->styleClasses, true) ? 'tab' : 'pill';
            $attributes['data-bs-target'] = sprintf('#%s-pane', $paneId);
            $attributes['role'] = 'tab';
            $attributes['aria-controls'] = $paneId . '-pane';
            $attributes['aria-selected'] = $item->isActive() ? 'true' : 'false';
        }

        return $tag->addAttributes($attributes)->content($item->getLabel())->encode($item->shouldEncodeLabel());
    }

    /**
     * Create the links for the navigation component.
     *
     * @return (A|Button)[] The links for the navigation component.
     */
    private function createLinks(): array
    {
        $links = [];

        foreach ($this->items as $item) {
            if ($item instanceof NavLink) {
                $links[] = $this->createLink($item);
            }
        }

        return $links;
    }

    /**
     * Checks whether a nav item is active.
     *
     * This is done by checking if {@see currentPath} match that specified in the `url` option of the nav item.
     *
     * @param NavLink $item The nav item to be checked.
     *
     * @return bool Whether the nav item is active.
     */
    private function isItemActive(NavLink $item): bool
    {
        if ($item->isActive()) {
            return true;
        }

        return $item->getUrl() === $this->currentPath && $this->activateItems;
    }

    /**
     * Checks whether a dropdown item is active.
     *
     * This is done by checking if {@see currentPath} match that specified in the `url` option of the dropdown item.
     * When the `url` option of a dropdown item is specified in terms of an array, its first element is treated as the
     * current path for the item, and the rest of the elements are the associated parameters.
     *
     * Only when its current path and parameters match {@see currentPath}, respectively, will a dropdown item be
     * considered active.
     *
     * @param Dropdown $dropdown The dropdown item to be checked.
     *
     * @return Dropdown The active dropdown item.
     */
    private function isDropdownActive(Dropdown $dropdown): Dropdown
    {
        $items = $dropdown->getItems();

        foreach ($items as $key => $value) {
            if (
                $this->activateItems
                && $value->getType() === DropdownItemType::LINK
                && $value->getUrl() === $this->currentPath
            ) {
                $items[$key] = DropdownItem::link($value->getContent(), $value->getUrl(), active: true);
            }
        }

        return $dropdown->items(...$items);
    }

    /**
     * Checks whether the nav component is tabs or pills.
     *
     * @return bool Whether the nav component is tabs or pills.
     */
    private function isTabsOrPills(): bool
    {
        return in_array(NavStyle::TABS, $this->styleClasses, true)
            || in_array(NavStyle::PILLS, $this->styleClasses, true);
    }

    /**
     * Checks whether any item in the dropdown is active.
     *
     * @param Dropdown $dropdown The dropdown to check.
     *
     * @return bool Whether any item in the dropdown is active.
     */
    private function hasActiveDropdownItem(Dropdown $dropdown): bool
    {
        foreach ($dropdown->getItems() as $item) {
            if ($item->isActive()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Renders the items for the nav component.
     *
     * @return Li[] The rendered items.
     */
    private function renderItems(): array
    {
        $items = [];

        foreach ($this->items as $item) {
            if ($item instanceof Dropdown) {
                if ($item->isVisible()) {
                    $items[] = $this->renderItemsDropdown($item);
                }
            } elseif ($item->isVisible()) {
                $items[] = $this->renderNavItem($item);
            }
        }

        return $items;
    }

    /**
     * Renders a dropdown item for the nav component.
     *
     * @param Dropdown $items The dropdown items to render.
     *
     * @return Li The rendered dropdown item.
     */
    private function renderItemsDropdown(Dropdown $items): Li
    {
        $dropDownItems = $this->isDropdownActive($items);
        $togglerClasses = ['nav-link', 'dropdown-toggle'];

        if ($this->activateParents && $this->hasActiveDropdownItem($dropDownItems)) {
            $togglerClasses[] = self::NAV_LINK_ACTIVE_CLASS;
        }

        return (new Li())
            ->addClass(...$this->dropdownCssClasses, ...$dropDownItems->getCssClasses())
            ->addContent(
                "\n",
                $dropDownItems
                    ->container(false)
                    ->togglerAsLink()
                    ->togglerClass(...$togglerClasses)
                    ->render(),
                "\n",
            )
            ->encode(false);
    }

    /**
     * Renders a nav item for the nav component.
     *
     * @param NavLink $item The nav item to render.
     *
     * @return Li The rendered nav item.
     */
    private function renderNavItem(NavLink $item): Li
    {
        $attributes = $item->getAttributes();

        Html::addCssClass($attributes, [self::NAV_ITEM_CLASS]);

        if ($item->hasContent()) {
            $attributes['role'] = 'presentation';
        }

        return (new Li())->addAttributes($attributes)->addContent("\n", $this->createLink($item), "\n");
    }

    /**
     * Renders the content for the tab component.
     *
     * @return string The rendered content.
     */
    private function renderTabContent(): string
    {
        $panes = [];

        foreach ($this->items as $item) {
            if ($item instanceof NavLink && $item->hasContent()) {
                $panes[] = $this->renderTabPane($item);
            }
        }

        if ($panes === []) {
            return '';
        }

        $paneAttributes = $this->paneAttributes;

        Html::addCssClass($paneAttributes, ['widget' => 'tab-content']);

        return "\n"
            . (new Div())
                ->addAttributes($paneAttributes)
                ->content("\n" . implode("\n", $panes) . "\n")
                ->encode(false)
                ->render();
    }

    /**
     * Renders a tab pane for the nav component.
     *
     * @param NavLink $item The tab pane to render.
     *
     * @return string The rendered tab pane.
     */
    private function renderTabPane(NavLink $item): string
    {
        $paneAttributes = $item->getPaneAttributes();

        Html::addCssClass($paneAttributes, ['widget' => 'tab-pane']);

        if ($this->fade) {
            Html::addCssClass($paneAttributes, ['transition' => 'fade']);
        }

        if ($item->isActive()) {
            Html::addCssClass(
                $paneAttributes,
                [
                    'show' => $this->fade ? 'show' : '',
                    'active' => 'active',
                ],
            );
        }

        return (new Div())
            ->attributes($paneAttributes)
            ->addAttributes(
                [
                    'role' => 'tabpanel',
                    'aria-labelledby' => $item->getId(),
                    'tabindex' => 0,
                ],
            )
            ->content($item->getContent())
            ->encode($item->shouldEncodeContent())
            ->id($item->getId() . '-pane')
            ->render();
    }
}
