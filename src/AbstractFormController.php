<?php

namespace CCasa\TP_POO;

abstract class AbstractFormController
{
    public array $errors = [];
    public string $success = "";

    public function handleRequest(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->processForm($_POST);
        }
    }

    abstract protected function processForm(array $postData): void;
}
