<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class basic_calc extends Controller
{
    function calc(Request $req){
        $a = $req->a;
        $b = $req->b;
        $dzialanie= $req->dzialanie;
        if($dzialanie==='+'){
            $wynik = $a + $b;
        }
        elseif($dzialanie==='-'){
            $wynik = $a - $b;
        }
        elseif($dzialanie==='*'){
            $wynik = $a * $b;
        }
        elseif($dzialanie==='/'){
            if($b==0){
                $wynik="Błąd dzielenia przez 0";
            }
            else{
                $wynik = $a / $b;
            }  
        }
        elseif($dzialanie==='#'){
            if($a<0){
                $wynik="Błąd pierwiastkowania ujemnej liczby";
            }
            else{
                $wynik = sqrt($a);
            }  
        }
        elseif($dzialanie==='^'){
            $wynik = 1;
            for($i=1;$i<=$b;$i++){
                $wynik = $wynik * $a;
            }
        }
        return view("basic_calculator",[
            "a" => $a,
            "b" => $b,
            "wynik" => $wynik,
            "dzialanie" => $dzialanie,
        ]);
    }
}
