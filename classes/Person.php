<?php
abstract class Person {
    protected $name;
    abstract public function getRole();

    public function getName() {
        return $this->name;
    }
}
