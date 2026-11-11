<?php
// Problema 3 - definitia testului, folosita atat de test.php cat si de rezultat.php.
// Raspunsurile corecte stau DOAR pe server: nu ajung niciodata in formular.

$INTREBARI = [
    1 => [
        'tip'     => 'radio',
        'text'    => 'Ce protocol traduce un nume de domeniu (ex. www.google.com) intr-o adresa IP?',
        'variante'=> ['a' => 'DHCP', 'b' => 'DNS', 'c' => 'FTP', 'd' => 'ARP'],
        'corect'  => 'b',
    ],
    2 => [
        'tip'     => 'radio',
        'text'    => 'Pe ce port asculta implicit un server HTTPS?',
        'variante'=> ['a' => '80', 'b' => '21', 'c' => '443', 'd' => '8080'],
        'corect'  => 'c',
    ],
    3 => [
        'tip'     => 'radio',
        'text'    => 'Cate niveluri are modelul de referinta OSI?',
        'variante'=> ['a' => '4', 'b' => '5', 'c' => '6', 'd' => '7'],
        'corect'  => 'd',
    ],
    4 => [
        'tip'     => 'radio',
        'text'    => 'Ce dispozitiv conecteaza retele diferite si alege drumul pachetelor pe baza adresei IP?',
        'variante'=> ['a' => 'Hub', 'b' => 'Switch', 'c' => 'Router', 'd' => 'Repetor'],
        'corect'  => 'c',
    ],
    5 => [
        'tip'     => 'radio',
        'text'    => 'Care dintre urmatoarele este o adresa IPv4 privata?',
        'variante'=> ['a' => '192.168.1.10', 'b' => '8.8.8.8', 'c' => '172.217.0.1', 'd' => '1.1.1.1'],
        'corect'  => 'a',
    ],
    6 => [
        'tip'     => 'checkbox',
        'text'    => 'Care dintre urmatoarele protocoale lucreaza la nivelul transport? (mai multe raspunsuri)',
        'variante'=> ['a' => 'TCP', 'b' => 'IP', 'c' => 'UDP', 'd' => 'HTTP'],
        'corect'  => ['a', 'c'],
    ],
    7 => [
        'tip'     => 'checkbox',
        'text'    => 'Care dintre urmatoarele sunt topologii de retea? (mai multe raspunsuri)',
        'variante'=> ['a' => 'Stea', 'b' => 'Magistrala (bus)', 'c' => 'Piramida', 'd' => 'Inel'],
        'corect'  => ['a', 'b', 'd'],
    ],
    8 => [
        'tip'     => 'text',
        'text'    => 'Cum se numeste comanda folosita pentru a testa daca un host raspunde in retea (trimite pachete ICMP Echo)?',
        'corect'  => 'ping',
    ],
];

const PUNCTE_PE_INTREBARE = 1;
const VARIANTA_TEST = 'A';
