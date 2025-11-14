<?php

namespace FacturaScripts\Plugins\TestPlugin\Controller;

use FacturaScripts\Core\Lib\ExtendedController\ListController;

/**
 * Este es un controlador específico para listados. Permite una o varias pestañas.
 * Cada una con un listado de los registros de un modelo.
 * Además, hace uso de archivos de XMLView para definir qué columnas mostrar y cómo.
 *
 * https://facturascripts.com/publicaciones/listcontroller-232
 */
class ListListTestModel extends ListController
{
    public function getPageData(): array
    {
        $data = parent::getPageData();
        $data['menu'] = '';
        $data['title'] = 'ListTestModel';
        $data['icon'] = 'fa-solid fa-search';
        return $data;
    }

    protected function createViews(): void
    {
        $this->createViewsListTestModel();
    }

    protected function createViewsListTestModel(string $viewName = 'ListListTestModel'): void
    {
        $this->addView($viewName, 'ListTestModel', '');
        
        // Esto es un ejemplo ... debe de cambiarlo según los nombres de campos del modelo
        // $this->addOrderBy($viewName, ['id'], 'id', 2);
        // $this->addOrderBy($viewName, ['name'], 'name');
        
        // Esto es un ejemplo ... debe de cambiarlo según los nombres de campos del modelo
        // $this->addSearchFields($viewName, ['id', 'name']);
    }
}
