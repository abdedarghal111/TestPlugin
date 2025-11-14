<?php

namespace FacturaScripts\Plugins\TestPlugin\Model;

use FacturaScripts\Core\Template\ModelClass;
use FacturaScripts\Core\Template\ModelTrait;

class TestModel extends ModelClass
{
    use ModelTrait;

    /** @var int */
    public $id;

    /** @var string */
    public $name;

    /** @var string */
    public $idselect1;

    /** @var string */
    public $idselect2;

    /** @var string */
    public $idselect3;

    /** @var string */
    public $idautocomplete1;

    /** @var string */
    public $idautocomplete2;

    /** @var string */
    public $idautocomplete3;

    public static function primaryColumn(): string
    {
        return 'id';
    }

    public static function tableName(): string
    {
        return 'testmodels';
    }
}