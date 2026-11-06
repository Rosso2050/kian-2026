<?php
/**
 * Created by PhpStorm.
 * User: bahymali
 * Date: 6/30/17
 * Time: 11:22 AM
 */

namespace App\Models;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class Menu
{
    protected $params;
    protected $items = [];
    protected $current;
    protected $currentKey;
    protected $loggedIn;

    public function __construct($params = [])
    {
        $this->loggedIn = Auth::check();
        $this->current = Request::url();
        $this->params = $params;
    }

    /*
     * Shortcut method for create a menu with a callback.
     * This will allow you to do things like fire an even on creation.
     *
     * @param callable $callback Callback to use after the menu creation
     * @return object
     */
    /*
     * Add a menu item to the item stack
     *
     * @param string $key Dot separated hierarchy
     * @param string $name Text for the anchor
     * @param string $url URL for the anchor
     * @param array $perms Permissions
     * @param integer $sort Sorting index for the items
     * @param string $icon URL to use for the icon
    */

    public static function create($callback, $params = [])
    {
        $menu = new Menu($params);
        $callback($menu);
        $menu->sortItems();

        return $menu;
    }

    public function add($key, $name, $url, $perms = [], $sort = 0, $icon = null)
    {
        $item = array(
            'key' => $key,
            'name' => $name,
            'url' => $url,
            'sort' => $sort,
            'icon' => $icon,
            'perms' => $perms,
            'children' => array()
        );

        $children = str_replace('.', '.children.', $key);

        $allowed = true;

        if (count($item['perms']) > 0) {
            $allowed = $this->allowed($item['perms']);
        }

        if ($allowed)
            array_set($this->items, $children, $item);

        if ($url == $this->current) {
            $this->currentKey = $key;
        }

    }

    public function allowed($perms)
    {
        foreach ($perms as $perm) {
            if (Gate::allows($perm))
                return true;
        }
        return false;
    }

    /*
     * Recursive function to loop through items and create a menu
     *
     * @param array $items List of items that need to be rendered
     * @param boolean $level Which level you are currently rendering
     * @return string
    */
    public function render($items = null, $level = 1)
    {
        $items = $items ?: $this->items;

        $attr = array(
            'class' => 1 === $level ? 'menu level-1' : 'level-' . $level
        );

        $menu = '<ul' . HTML::attributes($attr) . '>';

        foreach ($items as $item) {
            $classes = array('menu__item');
            $classes[] = $this->getActive($item);

            $has_children = sizeof($item['children']);

            if ($has_children) {
                $classes[] = 'parent';
            }

            $menu .= '<li' . HTML::attributes(array('class' => implode(' ', $classes))) . '>';
            $menu .= $this->createAnchor($item);
            $menu .= ($has_children) ? $this->render($item['children'], ++$level) : '';
            $menu .= '</li>';
        }

        $menu .= '</ul>';

        return $menu;
    }

    /*
     * Method to render an anchor
     *
     * @param array $item Item that needs to be turned into a link
     * @return string
     */
    private function createAnchor($item)
    {
        $output = '<a class="menu__item" href="' . $item['url'] . '">';
        $output .= $this->createIcon($item);
        $output .= $item['name'];
        $output .= '</a>';

        return $output;
    }

    /*
     * Method to render an icon
     *
     * @param array $item Item that needs to be turned into a icon
     * @return string
    */
    private function createIcon($item)
    {
        $output = '';

        if ($item['icon']) {
            $output .= sprintf(
                '<i class="fa fa-%s"></i> ',
                $item['icon']
            );
        }

        return $output;
    }

    /*
     * Method to sort through the menu items and put them in order
     *
     * @return void
    */
    private function sortItems()
    {
        usort($this->items, function ($a, $b) {
            if ($a['sort'] == $b['sort']) {
                return 0;
            }

            return ($a['sort'] < $b['sort'] ? -1 : 1);
        });
    }

    /*
     * Method to find the active links
     *
     * @param array $item Item that needs to be checked if active
     * @return string
    */
    private function getActive($item)
    {
        $url = trim($item['url'], '/');

        if ($this->current === $url) {
            return 'active current';
        }

        if (strpos($this->currentKey, $item['key']) === 0) {
            return 'active';
        }

        return '';
    }

    public function getAllParams()
    {
        return $this->params;
    }

    public function getParam($name)
    {
        if (isset($this->params[$name]))
            return $this->params[$name];
        else
            return null;
    }

    public function currentKey()
    {
        return $this->currentKey;
    }

    public function items()
    {
        return $this->items;
    }

}