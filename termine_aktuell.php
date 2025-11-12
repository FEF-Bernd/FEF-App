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
<link rel="stylesheet" type="text/css" href="css/termine_responsive.css">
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
  echo "<div class=\"category-filter\">";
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
  echo "</form>";
  echo "</div>";
	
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
      
  echo "<div class=\"termine-container\">";
  
  $current_day = "";
  $termine_array = array();
  
  // First, collect all appointments to determine last appointment of each day
  while ($daten_temp=mysql_fetch_array($result, MYSQL_ASSOC))
  {
    $termine_array[] = $daten_temp;
  }
    
      
  // Now process all appointments with card layout
  for($i = 0; $i < count($termine_array); $i++)
  {
    $daten = $termine_array[$i];
    $anzahl_termine++;
    $datum = $daten['Timestamp_datum'];
    
    $weekday = date("w", $datum);
    $weekdays = array("Sonntag", "Montag", "Dienstag", "Mittwoch", "Donnerstag", "Freitag", "Samstag");
    $weekdayname = $weekdays[$weekday];
    
    // Check if this appointment should be displayed
    if (($daten['Termin_Freigabe'] == '1') or ($daten['User_id'] == $user_id) or ($systemuser == "J"))
    {
      // Check for day change
      $datum_formatted = strftime("%d.%m.%Y", $datum);
      $day_key = $datum_formatted;
      
      if ($current_day != $day_key) {
        // New day - show day header
        echo "<div class=\"day-header\">".$weekdayname.", ".$datum_formatted."</div>";
        $current_day = $day_key;
      }
      
      // Check if this is the last appointment of the day
      $is_last_of_day = false;
      if ($i + 1 < count($termine_array)) {
        $next_datum = $termine_array[$i + 1]['Timestamp_datum'];
        $next_day_key = strftime("%d.%m.%Y", $next_datum);
        if ($next_day_key != $day_key) {
          $is_last_of_day = true;
        }
      } else {
        $is_last_of_day = true;
      }
      
      // Card classes
      $card_class = "termin-card fade-in";
      if ($daten['Termin_Freigabe'] == '0') {
        $card_class .= " pending-approval";
      }
      if ($is_last_of_day) {
        $card_class .= " last-of-day";
      }
      
      echo "<div class=\"".$card_class."\">";
      
      // Category logo
      echo "<div class=\"termin-logo\">";
      $logo_path = "";
      if ($daten['Land'] > 0) {
        // Try to get logo from database
        $sql_logo = "SELECT Logo_pfad FROM ff_land WHERE Land_id = '".$daten['Land']."'";
        $result_logo = mysql_query($sql_logo);
        if($result_logo && mysql_num_rows($result_logo)) {
          $logo_data = mysql_fetch_assoc($result_logo);
          if (!empty($logo_data['Logo_pfad']) && file_exists($logo_data['Logo_pfad'])) {
            $logo_path = $logo_data['Logo_pfad'];
          }
        }
      }
      
      if (!empty($logo_path)) {
        echo "<img src=\"".$logo_path."\" alt=\"Kategorie Logo\">";
      } else {
        // Placeholder logo
        $initial = substr($daten['Überschrift'], 0, 1);
        echo "<div class=\"termin-logo-placeholder\">".$initial."</div>";
      }
      echo "</div>";
      
      // Content area
      echo "<div class=\"termin-content\">";
      
      // Row 1: Description and Start Time
      echo "<div class=\"termin-row-1\">";
      echo "<div class=\"termin-beschreibung\">";
      echo "<a href=\"termine_aktuell_detail.php?ID=".$daten['ID']."\" title=\"Details zum Termin aufrufen\">".linker($daten['Überschrift'])."</a>";
      if($eingeloggt == 1 && isset($letzter_login) && $letzter_login < $daten['Ersterfassung']) {
        echo "<span class=\"termin-neu\">NEU</span>";
      }
      echo "</div>";
      $uhrzeit_von = strftime("%H:%M", $datum);
      echo "<div class=\"termin-startzeit\">".$uhrzeit_von."</div>";
      echo "</div>";
      
      // Row 2: Location
      echo "<div class=\"termin-row-2\">";
      echo "<div class=\"termin-ort\">".linker($daten['Ort'])."</div>";
      echo "</div>";
      
      // Row 3: Creator and Registrations
      echo "<div class=\"termin-row-3\">";
      echo "<div class=\"termin-ersteller\">";
      if($eingeloggt == 1) {
        echo "<a href=\"portal/useranzeige.php?ID=".$daten['User_id']."&command=term\" title=\"Benutzerprofil aufrufen\">".$daten['User']."</a>";
      } else {
        echo $daten['User'];
      }
      echo "</div>";
      
      // Calculate number of participants
      $anzahl = 0;
      $einsteller_angemeldet = 0;
      $einsteller = $daten['User_id'];
      
      $sql2 = "SELECT * FROM ff_anmeldung WHERE ID_termin= '".$daten['ID']."' ";
      $result2 = mysql_query($sql2) OR die(mysql_error());
      if(mysql_num_rows($result2)) {
        while ($daten2=mysql_fetch_array($result2, MYSQL_ASSOC)) {
          if($daten2['User_id'] == $einsteller) {
            $einsteller_angemeldet = 1;
          }
          $anzahl = $anzahl + $daten2['Anzahl'];
        }
      }
      if($einsteller_angemeldet == 0) {
        $anzahl = $anzahl + 1;
      }
      
      echo "<div class=\"termin-anmeldungen\">";
      echo $anzahl;
      if ($daten['Max_Teilnehmer'] > 0) {
        echo " / ".$daten['Max_Teilnehmer'];
      }
      echo " Personen";
      echo "</div>";
      echo "</div>";
      
      echo "</div>"; // End termin-content
      echo "</div>"; // End termin-card
    }
  }
  echo "</div>"; // End termine-container
  }
  else
  {
    echo "<p class =\"big\">Sorry, kein aktueller oder zuk&uuml;nftiger Termin / Event zur Auswahl vorhanden!<br/><br/>Wie w&auml;re es, wenn Du ein Event eintragen w&uuml;rdest???</p>";
  }

?>

</body>
</div>
<!-- Ende Textbereich //-->

</td></tr>
</html>
