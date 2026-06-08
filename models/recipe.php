<?php
class recipe {
    public $id;
    public $title;
    public $description;
    public $created_at;
    public $file;

    

    public function __construct($id, $title, $description, $created_at, $file){
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->created_at = $created_at;
        $this->file = $file;
        
    }
    
}

