<?php 
session_start (); 
$eingeloggt = 0;
$user_id = 0;
$systemuser = 'N';
if(isset($_SESSION["user_nickname"]))
{
  include "portal/user.php";
  $eingeloggt = 1;
}
include "../files/ff_config.php";
include 'portal/oeffne_db.php';
include "include/funktion_linker.php";
$wechsel_tag = 0;
$nummer_termin_woche = 0;
$wochentag_merker = 0;
$anzahl_wechsel = 0;
$linie_wechsel_tag = " style=\"border-top:2px solid Gainsboro !important\" \" ";
$anzahl_termine = 0;
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="de" xml:lang="de">
<head>
<title>Freizeitevents - Franken --> Die private Vermittlungsseite f&uuml;r Freizeitaktivit&auml;ten</title>
<?PHP 
// include"include/favicon.php"; 
include"include/meta.php";
?>
<link rel="stylesheet" type="text/css" href="include/format.css">
<link rel="stylesheet" type="text/css" href="include/print.css" media="print" />
<style type="text/css">
<!--

td {
  */border: px solid grey*/
  }
th {
  /*border: 0px solid Gainsboro */
  }
    

-->
</style>
</head>
<body onload="countdown()" 

<?PHP
echo $body_parameter; //aus meta.php
?>
>
<?PHP
$menuebene = 1;
include "include/head.php";
?>
<table border = "0" width = "100%" padding ="0">
<tr>
<?PHP
include "include/menu.php";
?>
</td>
<td class ="textbereich"> 
<div id="navinfo">
<span class="big">Navigation:</span> <img src="bilder/icon-ordner.png"/> <a href="index.php">Home</a> <img src="bilder/icon-ordner-offen.png" /> aktuelle Termine
</div>
<div id="rahmen">
<?PHP
// Anzeige Termine, bei denen der angemeldete Benutzer angemeldet ist
if($eingeloggt == 1)
{	
	$timestamp = time();

$sql = "SELECT ff_termine.ID, ff_anmeldung.User, ff_termine.Timestamp_Datum, ff_termine.Timestamp_datum_bis, ff_termine.Überschrift, ff_anmeldung.Anzahl, ff_anmeldung.Gaestenamen FROM ff_anmeldung, ff_termine WHERE ff_termine.Timestamp_datum > '".$timestamp."' and ff_anmeldung.User_id = '".$user_id."' and ff_termine.Geloescht != 'J' and ff_termine.ID = ff_anmeldung.ID_termin ORDER BY Timestamp_datum, Timestamp_datum_bis ASC";
	$result = mysql_query($sql) OR die(mysql_error());
	
  if(mysql_num_rows($result)) {
		$von = 99999999999999;
		$bis = 99999999999999;	  
		$ueberlappung = " ";
		echo "<h1>Deine Anmeldungen:</h1>";
		echo "<center>"; 
		echo "<table border=0>";
 		echo "<tr bgcolor=#BFBFBF>
          <th> </th>
		  <th>Von</th>
          <th>Bis</th>
          <th>&Uuml;berschrift</th>
		  <th>Anzahl</th> 
		  <th>G&auml;stenamen</th>
          </tr>";
		$anzahl = 0;
		$farbe  = 0;
 
    	while($row = mysql_fetch_assoc($result)) {
		
		echo "<tr valign=\"top\">"; 
    
		//Fall 1: Termin überlappt sich bei Beginn mit vorherigen Termin 
		//Fall 2: Termin liegt voll im vorherigen Termin
		//Fall 3: Termin überlappt sich mit Ende des vorherigen Termin
		
		if (     (($row['Timestamp_Datum'] <= $von) and ($row['Timestamp_datum_bis'] >= $von)) 
		      or (($row['Timestamp_Datum'] >= $von) and ($row['Timestamp_datum_bis'] <= $bis))
			  or (($row['Timestamp_Datum'] < $bis) and ($row['Timestamp_datum_bis'] > $bis))   )
		{
			$ueberlappung = "<b><font color = \"red\">Terminüberschneidung!</font></b>&nbsp;&nbsp;&nbsp;";
		}

		echo "<td>";
		echo $ueberlappung;	  
        echo "</td><td><a href=\"termine_aktuell_detail.php?ID=".$row['ID']."\"> 
          ".strftime ("%d.%m.%Y %H:%M", $row['Timestamp_Datum'])."</a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td>".strftime ("%d.%m.%Y %H:%M", $row['Timestamp_datum_bis'])."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td><td>".nl2br(linker($row['Überschrift']))."&nbsp;&nbsp;&nbsp;</td><td>";
    echo $row['Anzahl'];
    echo "</td><td>".$row['Gaestenamen'];
    echo "</td></tr>";
	
	$von = $row['Timestamp_Datum'];
	$bis = $row['Timestamp_datum_bis'];
	$ueberlappung= " ";
    }
echo "</table></center></p>";
}

}
// Ende Anzeige angemeldete Termine 
?>  
<h1>Aktuelle Termine:</h1>

<?PHP
//<p><center><span class="bigred">Wir bedanken uns bei allen herzlich, die in letzter Zeit eine Spende überwiesen haben. Sehr gefreut haben wir uns über die die eingerichteten Daueraufträge. Jeder Euro kommt dem Fortbestand der Webseite zu Gute! Danke!</span></center></p>

/*   WÄHREND CORONA (herausgenommen 2023-02-26)
<table border = 0><tr><td><b><font color = "red">Wichtige Corona Information:</font></b></td><td><p>Durchführung von und Teilnahme an Events erfolgt unter Einhaltung der geltenden Regelungen (Hygiene, Abstandsregeln, Mund-Nasenbedeckung, ... ). Wir bitten die anbietenden Mitglieder sich <b>vorab</b> von der Zulässigkeit Ihres Events zu überzeugen.<br/>
Mitglieder und Gäste halten bei Anreise und Event die geltenden Regelungen eigenverantwortlich ein.</br>
Bei Fragen gerne kurz melden.</b>
</td></tr></table>
*/
?>

<p>Hier erfolgt eine Auflistung aller Termine ab heute 
<?PHP
$auswahl_land = "Alle";
$heute = date ("d.m.Y");
echo "<span class = \"big\"> (".$heute.")</span>. Mit Klick auf die Beschreibung des Termins kommst Du zu einer Detailanzeige des Events. ";

if($eingeloggt == 1)
{
  echo "Mit einem Klick auf den Benutzernamen kannst Du in den Steckbrief des Mitglieds wechseln und Kontakt-Daten sehen.</p>";
  $sql1 = "SELECT AnzeigeNeu FROM ff_user WHERE ID = '".$user_id."' ";
  $result1 = mysql_query($sql1) OR die(mysql_error());
  if(mysql_num_rows($result1)) 
  {
    while ($daten1=mysql_fetch_array($result1, MYSQL_ASSOC))
    {
      $letzter_login = $daten1['AnzeigeNeu'];
    }    
  }
}

echo "</p>";

$aktuelle_zeit = time(); 
$sortierung = "";
if(isset($_POST['land']))
{
  $select_sort = $_POST['land'];
}  
else
{
  $select_sort = 'alle';
}

  //Kategorie auswählen 2017-05-08     --> war mal Bundesland!  
  echo "<form action=\"termine_aktuell.php\" method=\"post\">";
  echo "<b>Auswahl Kategorie: </b>";
  echo "<select name=\"land\"><option value =\"alle\"";
  if($select_sort == 'alle')
  {
    echo " selected";  
  }
  $resultID = @mysql_query("SELECT COUNT(ID) FROM ff_termine WHERE Timestamp_datum >= '".$aktuelle_zeit."' and Geloescht <> 'J' and Termin_Freigabe = 1");
  $anzahl    = @mysql_result($resultID,0); 
  echo ">Alle anzeigen (".$anzahl.")</option>";

  $sql2 = "SELECT * FROM ff_land ORDER BY Land_id";
  $result2 = mysql_query($sql2) OR die(mysql_error());
  if(mysql_num_rows($result2)) 
  {
    while ($daten2=mysql_fetch_array($result2, MYSQL_ASSOC))
    {
      $resultID = @mysql_query("SELECT COUNT(ID) FROM ff_termine WHERE Timestamp_datum >= '".$aktuelle_zeit."' and Geloescht <> 'J' and Land = '".$daten2['Land_id']." and Termin_Freigabe = 1'");
      $anzahl    = @mysql_result($resultID,0); 
      
      if($anzahl > 0)
      {
        echo "<option value= \"".$daten2['Land_id']."\"";
        if($select_sort == $daten2['Land_id'])
        {
          $sortierung = " and Land = ".$daten2['Land_id']."";
          echo " selected";
          $auswahl_land = $daten2['Land_name'];
          if($daten2['Land_id'] == 0)
          {
            $auswahl_land = "ohne Kategorie"; 
          }
        }
        if($daten2['Land_id'] != 0)
        {
          echo ">".$daten2['Land_name']." (".$anzahl.")</option>";      
        }
        else
        {
          echo ">ohne Kategorie (".$anzahl.")</option>";
        }
      }
    }
  }
  echo "</select> <input type=\"submit\" value=\"ausf&uuml;hren\">";

  echo " &nbsp;&nbsp;<span class = \"big\">gew&auml;hlte Sicht: </span>".$auswahl_land;
  
    echo "<br><br>";
	
  // ENDE Kategorie 

  $sql = "SELECT * FROM ff_termine WHERE Timestamp_datum >= '".$aktuelle_zeit."' and Geloescht <> 'J'".$sortierung." ORDER BY Datum ASC";
  $result = mysql_query($sql) OR die(mysql_error());
  if(mysql_num_rows($result)) 
  {
	  $woche = date("W", time());
    $jahr = date("Y", time());
    
    // Problem: Wenn Woche noch 53 des Vorjahrs, dann muss Jahr - 1 im Januar gerechnet werden
    // z. B. 1. bis 3. Jan 2009 ist noch Woche 53/2009
    $monat = date("m", time()); 
    if(($monat == 1) and ($woche > 50))
    {
      $jahr = $jahr - 1;
    }
    
    $jahr_woche = $jahr."".$woche;
      

  
  echo"<table width = \"100%\" cellpadding=\"5px\" ><tr valign = \"top\" bgcolor = WhiteSmoke><th width = \"10%\">Datum</br>Wochentag</th><th width = \"7%\">Start Uhrzeit</th><th width = \"50%\">Beschreibung<br/>Ort</th><th width = \"15%\">Ende Termin<br/>Wochentag</th><th width = \"15%\">Eingestellt von<br/>Anmeldungen</th>";

if($eingeloggt == 1)
{
  echo "<th width = \"5%\">Neu</th>";
  echo "<th width = \"5%\">GPS<br>Daten</th>";
}
echo "</tr>";
    
      
    while ($daten=mysql_fetch_array($result, MYSQL_ASSOC))
    {      
      $anzahl_termine++;
	  //$datum=strtotime($daten['Datum']);  // Timestamp
      $datum = $daten['Timestamp_datum'];
      
      $weekday = date("w", $datum);
      $weekdays = array("Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag");
      $weekdayname = $weekdays[$weekday];
      
      $terminwoche = date("W", $datum);
      
      // Wochentag fuer Ermittlung Timestamp des Montags der Woche (wegen Jahreswechsel (53/2009 bis 2.01.2010!)
      $wochentag = $weekday - 1;
      if($weekday == 0)
      {
        $wochentag = 6;
      }
      $datum_montag = $datum - (60*60*24 * ($wochentag));
      $terminjahr  = date("Y", $datum_montag);
      
      // Montag der letzten Woche ist schon KW 1 Folgejahr
      if( (date("m", $datum_montag) == 12 ) and ($terminwoche == '01') )
      {
        $terminjahr = $terminjahr + 1;  
      }
      
      $terminjahr_woche = $terminjahr."".$terminwoche;
      
      if($terminjahr_woche > $jahr_woche)
      {
        $jahr_woche = $terminjahr_woche;
		if ($anzahl_termine > 1)
		{	
			echo "</table>";
			//echo"<br/><b>Kalenderwoche: ".$terminwoche."/".$terminjahr."</b>";
			echo "<br>";
			
			echo"<table width = \"100%\" cellpadding=\"5px\" ><tr valign = \"top\" bgcolor = 'WhiteSmoke' ><th width = \"10%\">Datum</br>Wochentag</th><th width = \"7%\">Start Uhrzeit</th><th width = \"50%\">Beschreibung<br/>Ort</th><th width = \"15%\">Ende Termin<br/>Wochentag</th><th width = \"15%\">Eingestellt von<br/>Anmeldungen</th>";
			
			if($eingeloggt == 1)
			{
			  echo "<th width = \"5%\">Neu</th>";
			  echo "<th width = \"5%\">GPS<br>Daten</th>";
			}
			echo "</tr>";
		}		
		$nummer_termin_woche = 0;			// Zur Prüfung ob Tageswechsel in einer Woche vorliegt  2017-03-09
		$wechsel_tag = 0;
		$anzahl_wechsel = 0;
	  } 
      $nummer_termin_woche++;  // Zählt die Anzahl Termine einer Woche
	  if (($daten['Termin_Freigabe'] == '1') or ($daten['User_id'] == $user_id) or ($systemuser == "J"))
	  {	  
		  if (($weekdayname <> $wochentag_merker) and ($nummer_termin_woche > 1))
		  {
			  $wechsel_tag = 1;
			  $anzahl_wechsel++;
			  $wochentag_merker = $weekdayname;
		  }
		  else
		  {	
			$wechsel_tag = 0;
			$wochentag_merker = $weekdayname;
		  }
	  }	
		//Termin ist noch nicht freigegeben
		if ($daten['Termin_Freigabe'] == '0')
		{ 
			$hintergrundfarbe_zeile = 'bgcolor = yellow';
		}	
		else
		{
			$hintergrundfarbe_zeile = ' ';
		}
	  
	  if (($daten['Termin_Freigabe'] == '1') or ($daten['User_id'] == $user_id) or ($systemuser == "J"))
	  {	  
		  echo"<tr $hintergrundfarbe_zeile"; 
		  if ($wechsel_tag == 1)
		  {
			  echo $linie_wechsel_tag;
			  
		  }
		  echo "><td valign= \"top\" width = \"10%\">";
		  if (($wechsel_tag == 1) or ($nummer_termin_woche == 1) )
		  {
			  $datum = strftime ("%d.%m.%Y", $daten['Timestamp_datum']);
			  echo $datum."<br>";
			  echo $weekdayname;    //Wochentag nur in erste Zeile
		  }  
		  
		  echo "</td><td  valign =\"top\" width = \"7%\">";
			   
		  if($daten['Timestamp_datum_bis'] == 0)
		  {
			$datum_bis = "Kein Endedatum vorh.";
			$weekdaynamebis = "";
		  }
		  else
		  {
			$datumbis=strtotime($daten['Datum_bis']);
			$weekdaybis = date("w", $datumbis);
			$weekdaynamebis = $weekdays[$weekdaybis];  
			$datum_bis = strftime ("%d.%m.%Y %H:%M", $daten['Timestamp_datum_bis']);    
		  }
		  
		  $datum_von = strftime ("%d.%m.%Y %H:%M", $daten['Timestamp_datum']); 
		  $uhrzeit_von = strftime ("%H:%M", $daten['Timestamp_datum']);
				
		echo $uhrzeit_von."</td>";

		echo "<td valign= \"top\" width = \"50%\"><a href=\"termine_aktuell_detail.php?ID=".$daten['ID']."\" title=\"Details zum Termin aufrufen\">".linker($daten['Überschrift'])."</a><br/>".linker($daten['Ort'])."</td>";    
		
		  echo"<td valign =\"top\" width = \"15%\">".$datum_bis."<br/>".$weekdaynamebis."</td>";
		  
		  
		  echo "<td valign = \"top\" width = \"15%\">";
		  
		  if($eingeloggt == 1)
		  {
			echo "<a href=\"portal/useranzeige.php?ID=".$daten['User_id']."&command=term\" title=\"Benutzerprofil aufrufen\">".$daten['User']."</a>";
		  }
		  else
		  { 
			echo $daten['User'];
		  }
		  
		  $spendeiduser = $daten['User_id'];
		  echo " ";
		  include "include/sterne.php"; // Anzeige Sterne
		  
		  // Anzahl Teilnehmer ermitteln
		  $anzahl = 0;
		  $einsteller_angemeldet = 0;
		  $einsteller = $daten['User_id'];
				
		  $sql2 = "SELECT * FROM ff_anmeldung WHERE ID_termin= '".$daten['ID']."' ";
		  $result2 = mysql_query($sql2) OR die(mysql_error());
		  if(mysql_num_rows($result2)) 
		  {
			while ($daten2=mysql_fetch_array($result2, MYSQL_ASSOC))
			{
			  if($daten2['User_id'] == $einsteller)
			  {
			  
			   $einsteller_angemeldet = 1;  // Einsteller hat sich selbst angemeldet 
			  }
			  
			  $anzahl = $anzahl + $daten2['Anzahl'];
			}
		  }
		  if($einsteller_angemeldet == 0)
		  {
			$anzahl = $anzahl + 1;   //  Einsteller hinzurechnen, da nicht angemeldet.
		  }
		  
		  echo "<br/>".$anzahl;
		  
		  if ($daten['Max_Teilnehmer'] > 0)
		  {
			echo " von max. ".$daten['Max_Teilnehmer'];
		  }
		  
		  echo " Personen";
		  
		  echo "</td>";
			   
		  if($eingeloggt == 1)
		  {
			echo "<td align = \"center\" width = \"5%\">";
			$sql3 = "SELECT * FROM ff_termine_chat WHERE Termin_id = '".$daten['ID']."' and Zeitstempel > '".$letzter_login."' and User_id != '".$user_id."' and Geloescht!= 'J'";
			$result3 = mysql_query($sql3) OR die(mysql_error());
			if(mysql_num_rows($result3)) 
			{
			  echo "<a href=\"termine_aktuell_detail.php?ID=".$daten['ID']."#chat\"><img src=\"bilder/chat.jpg\" alt=\"Neuer Chattext\" title=\"Nach Deinem letzten Login wurde mind. ein neuer Chat-Text erfasst.\"/></a>";
			}    
			
			if($letzter_login < $daten['Ersterfassung'])
			{
			echo "<a href=\"termine_aktuell_detail.php?ID=".$daten['ID']."\"><img src=\"bilder/neu.gif\" width=\"30\" height=\"15\" alt=\"Neuer Termin\" title=\"Termin, der nach Deinem letzten Login erfasst wurde.\"/></a>";
			}
			echo "</td>";
			
			// GPS-Dateien
			echo "<td align =\"center\">";
			if($eingeloggt == 1) 
			{
			  if( ($user == $daten['User']) or ($systemuser == 'J') )  
			  {
				echo "<a href = \"portal/termine_gps_upload.php?ID=".$daten['ID']."\"><img src = \"bilder/GPS_up.jpg\" title = \"GPS-Dateien Upload\" alt = \"GPS-Dateien  Upload\" width = \"25\" hight = \"25\" /></a>";
			  }          
			  $neue_gps = 0;
			  
			  $sql4 = "SELECT * FROM ff_termine_bilder where Termin_id ='".$daten['ID']."' and Geloescht != 'J' and Gesperrt != 'J' and GPS_datei = 'J'";  
			  $result4 = mysql_query($sql4) OR die(mysql_error());
			  if(mysql_num_rows($result4)) 
			  {         
				echo "<a href = \"portal/termine_gps_anzeigen.php?ID=".$daten['ID']."\"><img src = \"bilder/GPS_down.jpg\" title = \"GPS-Dateien Download\" alt = \"GPS-Dateien Download\" width = \"25\" hight = \"25\" /></a>";
				while ($daten4=mysql_fetch_array($result4, MYSQL_ASSOC))
				  {
				  if($daten4['Zeitstempel'] > $letzter_login)
				  { 
					$neue_gps = 1;
				  }
				}
			  }
			  if($neue_gps == 1)
			  {
				echo"<img src=\"bilder/neu.gif\" width=\"30\" height=\"15\" alt=\"Neue GPS-Dateien\" title=\"Neue GPS-Dateien vorhanden, die nach Deinem letzten Login hochgeladen wurden.\"/>";
			  }
			  
			echo "</td></tr>";
			}	
		}
	  }        
    }
  }
  else
  {
    echo "<p class =\"big\">Sorry, kein aktueller oder zuk&uuml;nftiger Termin / Event zur Auswahl vorhanden!<br/><br/>Wie w&auml;re es, wenn Du ein Event eintragen w&uuml;rdest???</p>";
  }  
  echo "<table>";  

?>


</table>

</body>
</div>
<!-- Ende Textbereich //-->

</td></tr>
</html>
