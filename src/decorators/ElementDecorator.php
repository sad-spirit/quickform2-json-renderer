<?php

/*
 * This file is part of sad-spirit/quickform2-json-renderer package
 *
 * (c) Alexey Borzov <avb@php.net>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace sad_spirit\html_quickform2\json_renderer\decorators;

use HTML_QuickForm2_Element as Element;
use HTML_QuickForm2_Element_Select as Select;
use HTML_QuickForm2_JavascriptBuilder as JavascriptBuilder;
use sad_spirit\html_quickform2\json_renderer\exceptions\BadMethodCallException;

/**
 * A decorator for instances of Element used in Rules
 *
 * This basically replaces element's id by its name in JS code used for getting element value. With frameworks,
 * we are unlikely to use document.getElementById(), relying instead on 'values' field
 * returned in JSON and keyed by element names
 */
class ElementDecorator extends Element
{
    /**
     * @template-use CommonNodeMethods<Element>
     */
    use CommonNodeMethods;

    /** @noinspection PhpMissingParentConstructorInspection */
    public function __construct(Element $decorated)
    {
        $this->decorated = $decorated;
    }

    public function getJavascriptValue($inContainer = false): string
    {
        if ($this->decorated instanceof Select && null !== $this->decorated->getAttribute('multiple')) {
            $name = JavascriptBuilder::encode($this->decorated->getName() . '[]');
        } else {
            $name = JavascriptBuilder::encode($this->decorated->getName());
        }
        return $inContainer ? $name : "qf.\$v($name)";
    }

    public function __call($method, $arguments)
    {
        if (\method_exists($this->decorated, $method)) {
            return \call_user_func_array([$this->decorated, $method], $arguments);
        } elseif (\method_exists($this->decorated, '__call')) {
            return $this->decorated->__call($method, $arguments);
        }
        throw new BadMethodCallException(\sprintf(
            'Call to undefined method %s::%s()',
            \get_class($this->decorated),
            $method
        ));
    }
}
