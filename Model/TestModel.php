<?php

namespace FacturaScripts\Plugins\TestPlugin\Model;

use FacturaScripts\Core\Template\ModelClass;
use FacturaScripts\Core\Template\ModelTrait;

class TestModel extends ModelClass
{
    use ModelTrait;

    public static function primaryColumn(): string
    {
        return 'id';
    }

    public static function tableName(): string
    {
        return 'testmodels';
    }

    public function init()
    {
        $this->setColumn('id', 'integer', true);
        $this->setColumn('name', 'string');

        // Select widgets
        $this->setColumn('idselect1', 'string');
        $this->getColumn('idselect1')->type = 'select';
        $this->getColumn('idselect1')->relation = 'clientes';

        $this->setColumn('idselect2', 'string');
        $this->getColumn('idselect2')->type = 'select';
        $this->getColumn('idselect2')->relation = 'clientes';

        $this->setColumn('idselect3', 'string');
        $this->getColumn('idselect3')->type = 'select';
        $this->getColumn('idselect3')->relation = 'clientes';

        // Autocomplete widgets
        $this->setColumn('idautocomplete1', 'string');
        $this->getColumn('idautocomplete1')->type = 'autocomplete';
        $this->getColumn('idautocomplete1')->relation = 'clientes';

        $this->setColumn('idautocomplete2', 'string');
        $this->getColumn('idautocomplete2')->type = 'autocomplete';
        $this->getColumn('idautocomplete2')->relation = 'clientes';

        $this->setColumn('idautocomplete3', 'string');
        $this->getColumn('idautocomplete3')->type = 'autocomplete';
        $this->getColumn('idautocomplete3')->relation = 'clientes';
    }
}
