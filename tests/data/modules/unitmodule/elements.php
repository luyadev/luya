<?php

/**
 * @var \luya\web\Element $this
 */

return [
    'button' => function ($href, $name) {
        return '<a class="btn btn-primary" href="'.$href.'">'.$name.'</a>';
    },
    'teaserbox' => function ($title, $description, $buttonHref, $buttonName) {
        // @phpstan-ignore method.notFound (elements are called through Element::__call())
        return '<div class="teaser-box"><h1>'.$title.'</h1><p>'.$description.'</p>'.$this->button($buttonHref, $buttonName).'</div>';
    },
];
