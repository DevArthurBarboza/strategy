<?php

namespace Arthur\Strategy\Api;

interface DocumentValidatorInterface
{
    public function validate(string $document): bool;
}
