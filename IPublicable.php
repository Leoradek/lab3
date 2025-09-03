<?php
// Interfaz solicitada por el laboratorio
interface IPublicable {
    // Debe devolver un string con la información lista para imprimir
    public function getInfo(): string;
}
