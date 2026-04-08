<?php

namespace App\Livewire\Components\Search;

use Laracasts\Flash\Flash;;
use Livewire\Component;
use Livewire\Attributes\On; 

class Search extends Component
{
    public $data = [];
    public $unique = 0;
    public $model_name;
    public $model_name_snake;
    public $name;
    public $column;
    public $dependency;
    public $modelo_emit;
    public $id_selected;
    public $title = null;
    public $permission;

    public function mount($model_name, $column=null, $dependency=null, $id_selected=null, $title=null){
        $this->unique = uniqid();
        $this->model_name = $model_name;
        if($column == null){
            $this->column = 'name';
        }
        $this->dependency = $dependency;
        $this->id_selected = $id_selected;
        $this->name = $this->toSnakeCase($model_name) .'_id';
        $this->model_name_snake = $this->toSnakeCase($model_name) ;
        $this->getData();
        
        if($title != null){
            $this->title = $title;
        }
        $this->permission = lcfirst($this->toCamelCase($model_name)) . 's';
    }

    public function getData(){
        if($this->dependency == null){
            if($this->model_name){
                $model_name = ucfirst($this->toCamelCase($this->model_name));
                $model = app("App\\Models\\$model_name");
                $this->data = $model->select('id', $this->column . ' as name')->get()->toArray();
            }
        }else{
            if($this->dependency == $this->modelo_emit){
                $model_name = ucfirst($this->toCamelCase($this->model_name));
                $model = app("App\\Models\\$model_name");
                $column = $this->toSnakeCase($this->dependency) . '_id';
                $id = $this->modelo_emit[1];
                $this->data = $model->select('id', $this->column . ' as name')->where($column, $id)->get()->toArray();
            }
        }
    }

    #[On('item-selected')]
    public function selected($modelo_emit){
        $this->modelo_emit = $modelo_emit;
        $this->getData();
    }

    function toSnakeCase($string) {
        // Convertir a minúsculas y luego a snake_case
        $snakeCaseString = strtolower(preg_replace('/(?<!^)([A-Z])/', '_$1', $string));
        
        return $snakeCaseString; // Convierte la primera letra a minúscula
    }

    function toCamelCase($string) {
        $string = str_replace('_', '', ucwords($string, '_'));
        $string = $string;
        
        return $string;
    }

    function store($data){
        $model_name = ucfirst($this->toCamelCase($this->model_name));
        $model = app("App\\Models\\$model_name");
        // $this->validate($model::$rules);
        $record = $model->create($data);
        $this->getData();
        return  $record;
    }

    public function render()
    {
        return view('livewire.components.search.search');
    }
}
