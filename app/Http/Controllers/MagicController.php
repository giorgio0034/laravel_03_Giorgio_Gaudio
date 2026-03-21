<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MagicController extends Controller
{
    public function index()
{
$casate=[

['name'=>'Grifondoro','caratteristica'=>'coraggio','img' => 'grifondoro.jpg'],
['name'=>'Tassorosso','caratteristica'=>'lealta','img' => 'tassorosso.jpg'],
['name'=>'Serpeverde','caratteristica'=>'ambizione','img' => 'serpeverde.jpg'],
['name'=>'Corvonero','caratteristica'=>'inteligenza','img' => 'corvonero.jpg'],
];
return view('indice',['casate'=>$casate]);
}




public function show($nome)
{
    $casate = [
        ['name'=>'Grifondoro','descrizione'=>  'Casa dei coraggiosi, fondata da Godric Grifondoro...'],
        ['name'=>'Tassorosso', 'descrizione'=> 'Casa dei leali, fondata da Tosca Tassorosso...'],
        ['name'=>'Serpeverde', 'descrizione'=> 'Casa degli ambiziosi, fondata da Salazar Serpeverde...'],
        ['name'=>'Corvonero', 'descrizione'=>'Casa degli intelligenti, fondata da Corinna Corvonero...'],
    ];



    foreach ($casate as $casata) {
        if ($casata['name'] == $nome) {
            $casataSelezionata = $casata;
        }
    }

    return view('dettaglio', ['casata' => $casataSelezionata]);
}







}










