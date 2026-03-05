<?php
class Zodiac{
    function cek_data($data){
        return (isset($_GET[$data])) ? ($_GET[$data] == NULL) ? 0 : $_GET[$data] : 0;
    }

    function cek_zodiac($tgl, $bulan){
        // Capricorn = 21 sd 31 Desember - 1 sd 19 Januari
        if(($tgl >= 21 && $tgl <=31) && $bulan == 12){
            return "Capricorn";
        }else if(($tgl >= 1 && $tgl <=19) && $bulan == 1){
            return "Capricorn";
        }else if(($tgl >= 20 && $tgl <=31) && $bulan == 1){
            return "Aquarius";
        }else if(($tgl >= 1 && $tgl <=18) && $bulan == 2){
            return "Aquarius";
        }else if(($tgl >= 19 && $tgl <=28) && $bulan == 2){
            return "Pisces";
        }else if(($tgl >= 1 && $tgl <=20) && $bulan == 3){
            return "Pisces";
        }else if(($tgl >= 21 && $tgl <=31) && $bulan == 3){
            return "Aries";
        }else if(($tgl >= 1 && $tgl <=19) && $bulan == 4){
            return "Aries";
        }else if(($tgl >= 20 && $tgl <=30) && $bulan == 4){
            return "Taurus";
        }else if(($tgl >= 1 && $tgl <=20) && $bulan == 5){
            return "Taurus";
        }else if(($tgl >= 21 && $tgl <=31) && $bulan == 5){
            return "Gemini";
        }else if(($tgl >= 1 && $tgl <=20) && $bulan == 6){
            return "Gemini";
        }else if(($tgl >= 21 && $tgl <=30) && $bulan == 6){
            return "Cancer";
        }else if(($tgl >= 1 && $tgl <=22) && $bulan == 7){
            return "Cancer";
        }else if(($tgl >= 23 && $tgl <=31) && $bulan == 7){
            return "Leo";
        }else if(($tgl >= 1 && $tgl <=22) && $bulan == 8){
            return "Leo";
        }else if(($tgl >= 23 && $tgl <=31) && $bulan == 8){
            return "Virgo";
        }else if(($tgl >= 1 && $tgl <=22) && $bulan == 9){
            return "Virgo";
        }else if(($tgl >= 23 && $tgl <=30) && $bulan == 9){
            return "Libra";
        }else if(($tgl >= 1 && $tgl <=22) && $bulan == 10){
            return "Libra";
        }else if(($tgl >= 23 && $tgl <=31) && $bulan == 10){
            return "Scorpio";
        }else if(($tgl >= 1 && $tgl <=21) && $bulan == 11){
            return "Scorpio";
        }else if(($tgl >= 22 && $tgl <=30) && $bulan == 11){
            return "Sagitarius";
        }else if(($tgl >= 1 && $tgl <=21) && $bulan == 12){
            return "Sagitarius";
        }
    
    }
}

//instansiasi
$x = new Zodiac;

?>