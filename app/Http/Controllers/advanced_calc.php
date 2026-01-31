<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class advanced_calc extends Controller
{
    function acalc(Request $req){
        $a = $req->a;
        $b = $req->b;
        $c = $req->c;
        $wynik = 0;
        $wynikp = 0;
        $delta = ($b * $b) - (4 * $a * $c);
        $lin = null;
        $stala = null;
        $p = $req->p;
        $o = $req->o;
        $x1 = null;
        $x2 = null;
        $dzialanie= $req->dzialanie;
        if($dzialanie==='+'){
            $wynikp = $p + $o;
        }
        elseif($dzialanie==='-'){
            $wynikp = $p - $o;
        }
        elseif($dzialanie==='*'){
            $wynikp = $p * $o;
        }
        elseif($dzialanie==='/'){
            if($o==0){
                $wynikp="Błąd dzielenia przez 0";
            }
            else{
                $wynikp = $p / $o;
            }  
        }
        elseif($dzialanie==='#'){
            if($p<0){
                $wynikp="Błąd pierwiastkowania ujemnej liczby";
            }
            else{
                $wynikp = sqrt($p);
            }  
        }
        elseif($dzialanie==='^'){
            $wynikp = 1;
            for($i=1;$i<=$o;$i++){
                $wynikp = $wynikp * $p;
            }
        }elseif($a == 0 && $b== 0){
            $stala = 'To jest stała';
            $x1=null;
            $x2=null;
            $wynik=null;
            $delta=null;
        }
        elseif($a == 0 && $b != 0){
            $lin = 'To jest funkcja liniowa';
            $x1=null;
            $x2=null;
            $wynik=null;
            $delta=null;

        } 
        elseif ($delta == 0) {
            $wynik = (-$b) / (2 * $a);
            $x1=null;
            $x2=null;
        }
        elseif ($delta>0){
            $x1 = (-$b + sqrt($delta)) / (2*$a);
            $x2 = (-$b - sqrt($delta)) / (2*$a);
            $wynik = null;
        }
        else{
            $realPart = -$b / (2*$a);
            $imaginaryPart = sqrt(abs($delta)) / (2*$a);
            if($realPart===0){
                $x1 = $imaginaryPart . 'i';
                $x2 = $imaginaryPart . 'i';
                $wynik = null;
            }else{
                $x1 = $realPart . ' + ' . $imaginaryPart . 'i';
                $x2 = $realPart . ' - ' . $imaginaryPart . 'i';
                $wynik = null;
            }
        }
        return view("advanced_calculator", [
            "a" => $a,
            "b" => $b,
            "c" => $c,
            "delta" => $delta,
            "wynik" => $wynik,
            "x1" => $x1,
            "x2" => $x2,
            "lin" => $lin,
            "stala" => $stala,
            "p" => $p,
            "o" => $o,
            "wynikp" => $wynikp,
            "dzialanie" => $dzialanie,
        ]);
    }
}
