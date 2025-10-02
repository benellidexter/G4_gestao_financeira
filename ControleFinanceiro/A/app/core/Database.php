<?php

    Class Database extends PDO {
        public function __construct() {
            parent::__construct("mysql:host=localhost;dbname=bd_projeto", "root", "");
        }
    }