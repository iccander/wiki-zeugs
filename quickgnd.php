<!DOCTYPE html>
<html lang="de"><head><title>QuickGND</title>
<meta charset="utf-8">
<meta name="description" content=""><meta name="author" content="FR">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" type="text/css" href="https://tools-static.wmflabs.org/static/jquery-ui/1.11.1/jquery-ui.min.css">
<script src="https://tools-static.wmflabs.org/cdnjs/ajax/libs/jquery/2.2.0/jquery.min.js"></script>
<script src="https://tools-static.wmflabs.org/static/jquery-ui/1.11.1/jquery-ui.min.js"></script>
<script type="text/javascript" src="scripts.js" defer></script>
<style>label {display:block;padding-top:20px;font-family: sans-serif;}</style></head><body><p>
<img src="https://upload.wikimedia.org/wikipedia/commons/8/8e/Logo_Gemeinsame_Normdatei_%28GND%29.svg" width="50" height="50" alt="GND" lang="en" loading="lazy" align="middle">
<img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Tabler-icons_arrow-big-right-lines-filled.svg" alt="=>" lang="en" loading="lazy" align="middle"> 
<img src="https://upload.wikimedia.org/wikipedia/commons/c/c7/Commons_to_Wikidata_QuickStatements.svg" height="50" alt="Quickstatements" lang="en" loading="lazy" align="middle"> 
<img src="https://upload.wikimedia.org/wikipedia/commons/a/ac/Tabler-icons_arrow-big-right-lines-filled.svg" alt="=>" lang="en" loading="lazy" align="middle"> 
<img src="https://upload.wikimedia.org/wikipedia/commons/6/66/Wikidata-logo-en.svg" height="50" alt="Wikidata" lang="en" loading="lazy" align="middle"></p>
<?php
include_once 'const.php';
include_once 'queries.php';
$lobid=$item=$wirkung=$gnds=$QidByGND=$sexByQid=$union=[];
$qs='';
function flip(string $fullname):string {  // Bsp.: "Schwerin, Johann Christoph Herrmann, Graf von"
	if (($p=strpos($fullname,', ')) !== false) return str_replace(',','',substr($fullname,$p+2)).' '.substr($fullname,0,$p);
	else return $fullname; // wenn Name ohne Komma
}
echo '<form action="'.htmlspecialchars($_SERVER["SCRIPT_NAME"]).'" method="GET">';
echo '<div style="float:left;margin-right:15px;">';
echo '<label for="person">Person in GND</label>'; 
echo '<input type="text" id="person" class="search-gnd" style="width:250px" placeholder="suchen"/></div>';
echo '<div style="float:left;margin-right:15px;"><label for="id">GND-ID</label><input type="text" name="gnd" id="id" style="width: 80px" '; 
echo ($gnd=trim($_REQUEST['gnd'] ?? '')) ? 'value="'.$gnd.'">': 'placeholder="eingeben">';
?>
</div>
<input type="image" src="https://upload.wikimedia.org/wikipedia/commons/8/83/Wikidata-check.svg" height="45" alt="Submit" style="float:left;padding-top:15px;margin-right:35px;">
<?php
if ($gnd !== '') $lobid=lobid($gnd); 
if (!empty($lobid["type"][0])) { // wenn GND gültig/vorhanden

// Auslesen spezieller Eigenschaften insb. Namen
	$vornamen= ($lobid["realNameOfThePerson"][0]["forename"][0] ?? '')	// "Johann Christoph Friedrich" von Schiller
		.' '.($lobid["preferredNameEntityForThePerson"]["forename"][0] ?? '');	// "Friedrich" Schiller
	$vornamen=preg_replace('/(?<!-)\b\p{L}\.(?:[\s-]*\p{L}\.)*(?![-\p{L}])\s*/u','',$vornamen); // Initialen wie H., H. J., H.-J. entfernen
	$vornamen=array_unique(preg_split('/\s+/',trim($vornamen),-1,PREG_SPLIT_NO_EMPTY)); // [Johann] [Christoph] [Friedrich] -([Friedrich])
	$famname =trim($lobid["preferredNameEntityForThePerson"]["surname"][0] ?? '');
	$von=$lobid["preferredNameEntityForThePerson"]["prefix"][0] ?? '';
	if ($von && !str_ends_with($von, "'")) $von.=' ';  // "d'Alembert" oder "l'Hôpital" ohne Leerzeichen nach Adelsprädikat
	$label=flip($lobid["preferredName"] ?? '');

	if ($info=array_filter((array)($lobid["biographicalOrHistoricalInformation"] ?? [])))
		$item['Dde'][0]=quote(implode(', ', $info)); // statt Schleife! Bsp.: https://lobid.org/gnd/107830498X.json

	foreach (($lobid["variantName"]??[]) as $alias) $item["Ade"][]=quote(flip($alias));

	foreach (($lobid["pseudonym"]??[]) as $pseudonym) {
		if (!empty($pseudonym["label"])) $item['P742'][]=quote(flip($pseudonym["label"]));
	}
	if (!empty($lobid["academicDegree"][0])) {
		$grad=str_replace(' ','', $lobid["academicDegree"]); // "Dr. med. dent." --> "Dr.med.dent.")
		foreach (DEGREES as $degree =>$degreeqid) {  
			$grad =str_ireplace($degree,'',$grad,$count);
			if ($count > 0) $item['P512'][]=$degreeqid;
		}
	}
	// Geschlecht 
	switch (substr(strrchr($lobid["gender"][0]["id"] ?? '',"#"),1)){
		case 'male': $item['P21'][0]= MALE; break;
		case 'female': $item['P21'][0]= FEMALE; break;
	}
	// Lebensdaten
	foreach (['dateOfBirth'=>'P569','dateOfDeath'=>'P570'] as $field=>$prop) {
		$len=strlen($date=$lobid[$field][0] ?? '');
		if ($len === 4)  $item[$prop][0]='+'.$date.JAHRGENAU;
		if ($len === 10) $item[$prop][0]='+'.$date.TAGGENAU;
	}
	if (($period=trim($lobid["periodOfActivity"][0] ?? '')) !== '')
		strlen($period) === 4 ? $item['P1317'][]='+'.$period.JAHRGENAU : $wirkung=preg_split('/\s*-\s*/', $period);
	if (!empty($wirkung[1])) {
		if (strlen($wirkung[1])===4) $item['P2032'][]='+'.$wirkung[1].JAHRGENAU;
		if (strlen($wirkung[0])===4) $item['P2031'][]='+'.$wirkung[0].JAHRGENAU;
	}
	// Lobid-Kennung => Wikidata Property, mit GND-IDs --> z.B. $lobid["placeOfBirth"][0]["id"]
	// https://d-nb.info/standards/elementset/gnd#acquaintanceshipOrFriendship
	foreach (array_keys(PROPERTIES) as $property) { // gebündelte SPARQL-Abfrage aller in PROPERTIES definierten GNDs auf einmal
		foreach (($lobid[$property] ?? []) as $prop) {
			$lobidGND=substr(strrchr($prop["id"], "/"), 1);
			$lobidGND && $gnds[PROPERTIES[$property]][]=$lobidGND;
		}
	}
	$flatGnds=!empty($gnds) ? array_merge(...array_values($gnds)) : [];   // GNDs aus $gnds flachziehen
	$flatgnds=array_unique([...$flatGnds,$gnd]); // Dubletten entfernen; Qid der eigenen GND in Wikidata gleich mit nachschlagen
	$rows=sparqlfeld('SELECT DISTINCT (STRAFTER(STR(?u), "/entity/") AS ?qid) ?gnd (STRAFTER(STR(?sexUri), "/entity/") AS ?sex) WHERE { VALUES ?gnd { "'
		.implode('" "',$flatgnds).'" } ?u wdt:P227 ?gnd. OPTIONAL { ?u wdt:P21 ?sexUri. } }');
	foreach ($rows as $row) if (!empty($row['gnd']['value']) && !empty($row['qid']['value'])) {
		$QidByGND[$row['gnd']['value']]=$row['qid']['value'];                                   //Lookup-Tabelle für Qid u.
		if (!empty($row['sex']['value'])) $sexByQid[$row['qid']['value']]=$row['sex']['value']; //... für Geschlecht (von Verwandten)
	} 
	$missing = array_diff($flatgnds,array_keys($QidByGND ?? []),[$gnd]);			// Noch nicht identifizierte GNDs von Orten, Verwandten usw.
	if (!empty($missing)) foreach ((lobid($missing)['member'] ?? []) as $member) {  // mit einem gesammelten Lobid-Abruf einlesen 
		$saQid = $saViaf = $saGeoname = $saBNF = $saLoC = $saSex = null;
		foreach (($member['sameAs'] ?? []) as $sameAs) {							// und einzeln durchkämmen nach sameAs-IDs wie VIAF usw.
			$sameAsId = $sameAs['id'] ?? '';
			if ($sameAsId === '') continue;
			if (str_contains($sameAsId,'wikidata.org/entity/')) { $saQid = basename(parse_url($sameAsId, PHP_URL_PATH) ?: ''); break;} 
			elseif (str_contains($sameAsId,'viaf.org/viaf/')) $saViaf = basename(parse_url($sameAsId, PHP_URL_PATH) ?: '');
			elseif (str_contains($sameAsId,'sws.geonames.org/')) $saGeoname = basename(parse_url($sameAsId, PHP_URL_PATH) ?: '');
			elseif (preg_match('~data\.bnf\.fr/(ark:/[^/?#]+)~', $sameAsId, $match)) $saBNF = $match[1];
			elseif (str_contains($sameAsId, 'id.loc.gov/authorities/')) $saLoC = basename(parse_url($sameAsId, PHP_URL_PATH) ?: '');
		}
		if (!$saQid) {		$subselects=[];  // Nur wenn kein Wikidata-Eintrag in den Lobid-GND-Daten Qid per SPARQL suchen
			if ($saViaf)	$subselects[]='{ ?u wdt:P214 "'. $saViaf.'". }';
			if ($saGeoname)	$subselects[]='{ ?u wdt:P1566 "'.$saGeoname.'". }';
			if ($saBNF)		$subselects[]='{ ?u wdt:P268 "'. $saBNF .'". }';
			if ($saLoC)		$subselects[]='{ ?u wdt:P244 "'. $saLoC .'". }';
			if ($subselects) {
				$row=sparql('SELECT DISTINCT (STRAFTER(STR(?u),"/entity/") AS ?q) (STRAFTER(STR(?sexUri),"/entity/") AS ?sex) WHERE {'
					.implode(' UNION ',$subselects).' OPTIONAL { ?u wdt:P21 ?sexUri. } } ORDER BY DESC(BOUND(?sexUri)) DESC(?sex)');
				$saQid = $row['q']['value'] ?? null;
				$saSex = $row['sex']['value'] ?? null;
			}
		}
		if ($saQid) {
			$QidByGND[$member['gndIdentifier']]=$saQid;
			if ($saSex) $sexByQid[$saQid] = $saSex;
		}
	} 
	foreach ($gnds as $property => $values) {  // GNDs den jeweiligen Wikidata-Eigenschaften zuordnen
		foreach ($values as $lobidGND) if (!empty($QidByGND[$lobidGND])) { // Mutter oder Vater (Fallback)
			if ($property === 'ELTERN') $item[($sexByQid[$QidByGND[$lobidGND]] ?? '') === FEMALE ? 'P25' : 'P22'][]= $QidByGND[$lobidGND];
			else $item[$property][]= $QidByGND[$lobidGND];
		}
	}
	$missing=array_diff($flatgnds,array_keys($QidByGND ?? []), [$gnd]);

	// Homepages
	$urls=array_column((array)($lobid['homepage'] ?? []),'id');
	$urls=array_filter($urls,'is_string');
	if ($urls) $item['P973']=array_map('quote',$urls);

	// Sprache
	foreach(($lobid["languageCode"] ?? []) as $spr) if (($pos=strpos($spr["id"],'iso639-2'))!==false){
		$iso=substr($spr["id"],$pos+9);
		switch($iso){
			case 'ger': $item['P1412'][]="Q188"; break;
			case 'eng': $item['P1412'][]="Q1860"; break;
			case 'fre': $item['P1412'][]="Q150"; break;
			default: $query='SELECT (STRAFTER(STR(?u),"/entity/") AS ?q) WHERE {?u wdt:P219 "'.$iso.'"}';
					 $item['P1412'][]=sparql($query)['q']['value'];
		}
	}
	// VIAF, ISNI, ORCID und Q-ID aus Lobid auslesen
	$item['P227'][0]=quote($gnd);
	foreach (array_column($lobid['sameAs'] ?? [],'id') as $saID) {
		if (($pos = strpos($saID,'viaf.org')) !== false) $item['P214'][0]= quote(substr($saID,$pos + 14));
		elseif (($pos = strpos($saID,'wikidata.org')) !== false) $qid= substr($saID,$pos + 20);
		elseif (($pos = strpos($saID,'isni.org')) !== false) $item['P213'][0]= quote(substr($saID,$pos + 14));
		elseif (($pos = strpos($saID,'orcid.org')) !== false) $item['P496'][0]= quote(substr($saID,$pos + 10));
		elseif (strpos($saID,'filmportal.de') !== false) $item['P2639'][0]= quote(substr(rtrim($saID,'/'),-32));
		else foreach (GNDPORTALE as $portal => $prop) if (str_contains($saID,$portal)) { // Kalliope, Lagis, Saebi ...
			$item[$prop][0] = $item['P227'][0]; break;  // $item['P227'][0]==quote($gnd), s.o.
		}
	}
	if (empty($qid)) $qid=$QidByGND[$gnd];  // Wenn in Lobid keine Q-ID, dann aus Wikidata-Gesamtabruf
	if (empty($qid)) {                      // und dann erst VIAF und ORCID match versuchen, 
		if (!empty($item['P214'][0])) $union[]='{?u wdt:P214 '.$item['P214'][0].'}'; // wenn VIAF und/oder
		if (!empty($item['P496'][0])) $union[]='{?u wdt:P496 '.$item['P496'][0].'}'; // ORCID in LOBID vorhanden
		if ($union) $qid=sparql('SELECT (STRAFTER(STR(?u), "/entity/") AS ?q) WHERE {'.implode(' UNION ',$union).'} GROUP BY ?u')['q']['value'] ?? '';
	}
	// Q-ID des Familiennamen mit Priorisierung des spezifischeren Adelsnamens (mit von länger als ohne) und Sprache (de alphabetisch vor mul)
	if (!empty($famname)) {  // es gibt auch seltene Fälle ohne Familiennamen
		$row=sparql('SELECT DISTINCT (STRAFTER(STR(?u), "/entity/") AS ?q) WHERE { ?u wdt:P31 ?s; rdfs:label ?lbl. ?s (wdt:P279*) wd:Q101352. VALUES ?lbl {' 
			.(!empty($von) ? quote(trim($von.$famname)).'@de '.quote(trim($von.$famname)).'@mul ' : '')
            .quote($famname).'@de '.quote($famname).'@mul}} ORDER BY DESC (STRLEN(STR(?lbl))) (LANG(?lbl)) (STRLEN(STR(?u)))');
		if (!empty($row['q']['value'])) $item['P734'][0]=$row['q']['value'];
	}
	$g=0; // Q-ID der Vornamen mit Geschlecht nach kleinstem numerischem QID-Wert
	if (is_array($vornamen) && $vornamen) { // wenn Array > 0
		$query='SELECT ?vn (MIN(xsd:integer(STRAFTER(STR(?v), "/entity/Q"))) AS ?q) (STRAFTER(STR(?gUri), "/entity/") AS ?g)
		WHERE { VALUES ?gUri { wd:'.BOYSNAME.' wd:'.GIRLSNAME.' } VALUES ?nm { ';
		foreach ($vornamen as $vorname) $query.=' '.quote($vorname).'@de '.quote($vorname) . '@mul';
		$query.= ' } ?v rdfs:label ?nm; wdt:P31 ?gUri. BIND(STR(?nm) AS ?vn) } GROUP BY ?vn ?gUri';
		$rows=sparqlfeld($query);
		if (empty($item['P21'][0])) { // nur wenn in GND nicht belegt, was durchaus vorkommt
			foreach ($rows as $row) switch ($row['g']['value'] ?? '') {
				case GIRLSNAME: $g++; break; // weibl. Vorname
				case BOYSNAME:  $g--; break; // männl. Vorname
			}
			if ($g!=0) $item['P21'][0]=($g>0)? FEMALE : MALE;  //nur eindeutige Geschlechtszuordnung
		}
		foreach ($rows as $row) {
			if (empty($row['q']['value'])) continue;
			$genus=$row['g']['value'] ?? '';
			if (!empty($item['P21'][0])) { // nur die zum Geschlecht passenden Vornamen
				if (($genus === GIRLSNAME && $item['P21'][0] === FEMALE) || ($genus === BOYSNAME && $item['P21'][0] === MALE))
					$item['P735'][]='Q'.$row['q']['value'];
			} elseif ($genus === GIRLSNAME) $item['P735'][]='Q'.$row['q']['value'];  //Rückfallposition Unisex- auf Mädchenname (Andrea, Maria usw.)
		}
	}

	// Ausgabe

	$qslabel='</form><br style="clear:both;" /><label id="output" for="quickstatement">QuickStatements für GND <a href="https://lobid.org/gnd/'.$gnd.'" target="_blank" rel="noreferrer noopener">'.$gnd.'</a>';
	if (empty($qid)){
		$qs="CREATE\n"; // wenn nicht in Wikidata, dann anlegen
		$ref="LAST\t";   // Referenz auf neu angelegtes
		echo '<div style="float:left;margin-right:10px;"><label for="wikidata">Wikidata</label>';
		echo '<select id="wikidata" style="background-color:White;width:350px"><option value="LAST">-- unverknüpfte Person auswählen --</option>';
		$lbl=str_replace('"','',$label);				// evtl. Anführungszeichen für SPARQL entfernen
		foreach (['de','mul','en','fr','it'] as $lg) {  // einzelne UNION-Zweige pro Sprache optimiert für QLever
			$zweige[]='{ ?item rdfs:label "'.$lbl.'"@'.$lg.' ; wdt:P31 wd:Q5 . }';
			$zweige[]='{ ?item skos:altLabel "'.$lbl.'"@'.$lg.' ; wdt:P31 wd:Q5 . }';
		}
		$union=implode(' UNION ',$zweige);
		// 1052684564
		// gleichnamige Personen in Wikidata ohne GND mit Beschreibung in dt. (engl. Fallback) und Lebensjahren
		$rows=sparqlfeld('SELECT (STRAFTER(STR(?item), "/entity/") AS ?q) (SAMPLE(COALESCE(?descDe, ?descEn)) AS ?itemDescription) (GROUP_CONCAT(DISTINCT STR(YEAR(?dob)); SEPARATOR = "/") AS ?geb) (GROUP_CONCAT(DISTINCT STR(YEAR(?dod)); SEPARATOR = "/") AS ?tod) WHERE { { ' 
			.$union.' } FILTER NOT EXISTS { ?item wdt:P227 ?gnd } OPTIONAL { ?item schema:description ?descDe . FILTER(LANG(?descDe) = "de") } OPTIONAL { ?item schema:description ?descEn . FILTER(LANG(?descEn) = "en") } OPTIONAL { ?item wdt:P569 ?dob . } OPTIONAL { ?item wdt:P570 ?dod . } } GROUP BY ?item ORDER BY DESC(?geb) LIMIT 20');
		foreach ($rows as $row) {
			$feld=$label.' | '.($row['geb']['value']??'').'-'.($row['tod']['value']??'').' | '.($row['itemDescription']['value']??'');
			echo '<option value="'.$row['q']['value'].'">'.$feld.'</option>';
		}
		echo '</select></div>';
	} else {
		$ref="{$qid}\t"; // oder auf Q-ID
		$qslabel.=' = <a href="https://www.wikidata.org/wiki/'.$qid.'" target="_blank" rel="noreferrer noopener">'.$qid.'</a>';
		// Wikidata-Daten in Datenfeld eintragen
		echo '<div style="float:left;margin-right:10px;"><label for="wikidata">Wikidata</label>'; 
		// --> Wikidata
		$query='SELECT ?itemLabel ?itemDescription (YEAR(?dob) AS ?geb) (YEAR(?dod) AS ?tod) WHERE { VALUES ?item { wd:'.$qid.
		' } OPTIONAL { ?item wdt:P569 ?dob. } OPTIONAL { ?item wdt:P570 ?dod. } SERVICE wikibase:label {bd:serviceParam wikibase:language "de,mul,en,fr,it".}}';
		$row=sparql($query);
		$feld = ($row['itemLabel']['value'] ?? '').' | '.($row['geb']['value'] ?? '').'-'
			.($row['tod']['value'] ?? '').' | '.($row['itemDescription']['value'] ?? '');
		echo '<select id="wikidata" style="background-color:White;width:350px"><option value="">'.$feld.'</option></select></div>';
		} 
	echo "{$qslabel}</label>\n";

	$qs.="{$ref}Lmul\t\"{$label}\"\n{$ref}Lde\t\"{$label}\"\n"; //mul: "Standard für alle Sprachen"
	if (empty($qid)) $qs.="{$ref}P31\tQ5\n"; // Mensch nur bei neuem Eintrag

	$gndheute="\tS248\tQ36578\tS227\t\"{$gnd}\"\tS813\t+".date('Y-m-d').TAGGENAU."\n";

	foreach ($item as $prop => $vals) $item[$prop]=array_unique($vals);  // Dubletten innerhalb derselben Property
	foreach (['P22','P25','P26','P40','P1290','P3373','P3448' ...array_keys(FAMILYMAP)] as $key) // property-übergreifende Bereinigung potentiell doppelter Verwandtenangaben
    if (!empty($item[$key])) $item[VERWANDTE]=array_diff($item[VERWANDTE] ?? [],$item[$key]);
	foreach (array_unique([...SORTIERUNG, ...array_keys($item)]) as $key) {
		if (empty($item[$key])) continue;
		foreach ($item[$key] as $i) {
			if (empty($i)) continue;
			if (isset(FAMILYMAP[$key])) { // Spezialfälle Verwandte P1038 mit P1039-Qualifikator
				$sex=$sexByQid[$i] ?? '';  // Geschlecht aus GND-SPARQL-Abfrage
				$qs .= $ref.VERWANDTE."\t".$i;
				if (!empty(FAMILYMAP[$key][$sex])) $qs .= "\tP1039\t".FAMILYMAP[$key][$sex];
				$qs .= $gndheute;
				continue;
			}                // Ausgabe des Statements
			$qs.= "{$ref}{$key}\t{$i}";
			switch ($key){   // und der Quelle
				case 'Dde':  // Beschr. dt.
				case 'Ade':  // Alias dt.	
				case 'P734': // Familienn.
				case 'P735': // Vorn.
					$qs.="\n"; // ohne Quellenangabe
					break;
				case 'P21': 
					if ($g<>0) {$qs.="\tS887\tQ69652498\n";} // anh. Vornamen vermutetes Geschlecht
					else {$qs.=$gndheute;} 
					break;
				case 'P3342': // ohne break + default
					$qs.="\tP3831\tQ17297777"; // fungiert als: Freund
				default: $qs.=$gndheute;
			}
		}
	}	
} else { // kein Parameter GND --> leere Startseite
	$qs="Mit diesem Tool lassen sich Personendaten aus der GND via QuickStatements nach Wikidata portieren.\n\n".
		"Ist die gesuchte oder direkt eingegebene GND (bzw. eine korrespondierende VIAF- oder ORCID-ID) noch nicht in Wikidata vorhanden, wird eine Neuanlage für QuickStatements erzeugt. Ein Klick auf das große + schickt die Daten unmittelbar an QuickStatements.\n\n".
		"Im Wikidata-Dropdown-Menü stehen Personen als mögliche Verknüpfungspartner zur Auswahl, die in Wikidata einen gleichen Namenseintrag haben und noch nicht mit einer GND verknüpft sind. Aufgelistet sind hier nur exakte Namensübereinstimmungen. Deshalb vorher trotzdem immer noch einmal prüfen, ob es den Namenseintrag in Wikidata vielleicht doch schon gibt! Ist dies der Fall, dann einfach in Wikidata die GND hinzufügen und eine halbe Minute warten. Danach erzeugt der Aufruf dieses Tools statt eines Neueintrags eine Ergänzung um die in der GND vorhandenen Elemente.\n\n". 
		"Bei vorhandenem Wikidata-Eintrag werden bereits vorhandene Parameter (P1234 ...) von QuickStatements im Regelfall übrigens nicht überschrieben, sondern nur um die Quellenangabe (hier GND) ergänzt. ".
		"Einzige Ausnahme: Label (Lde, Lmul) und Beschreibung (Dde) werden durch QuickStatements überschrieben. Hier ist also größte Vorsicht geboten und es sollten vorm Senden an QuickStatements die betreffenden Zeilen aus dem Textfeld gelöscht werden, wenn kein Überschreiben gewünscht ist!";
	echo '<div style="float:left;margin-right:10px;"><label for="wikidata" style="color:Gray;">Wikidata</label>'; 
    echo '<select disabled id="wikidata" style="background-color:White;width:350px"><option value="">-- unverknüpfte Person auswählen --</option></select></div>';	
	echo '</form><br style="clear:both;" /><label for="quickstatement">QuickStatements</label>';
} 
//in jedem Fall auszuführender Code:

echo '<form><textarea id="quickstatement" style="height:350px;width:800px;overflow:scroll;">'.$qs.'</textarea><br />';
if (is_array($missing) && $missing) {
	echo '<div style="font-family: sans-serif;">';
	echo '<b style="color:Red;">Hinweis:</b> Wegen fehlender Wikidata-Zuordnung des GND-Identifikators nicht auflösbare Entitäten:<br />';
	foreach (array_unique($missing) as $mssng) echo ' &bull; <a target="_blank" href="https://d-nb.info/gnd/'.$mssng.'">'.$mssng.'</a>'; 
	echo ' --> Bitte erst in Wikidata zuordnen. Danke!'; 
}
?> <br /><br />
<a onclick="sendQS()" style="cursor: pointer;"><img src="https://upload.wikimedia.org/wikipedia/commons/b/bc/Plus_Wikidata.svg" height="50" alt="Wikidata-Plus" lang="en" loading="lazy"></a>
</form><br /><br />
<div style="font-family: sans-serif;">Quellcode auf <a href="https://github.com/iccander/wiki-zeugs/blob/main/quickgnd.php" target="_blank" rel="noreferrer noopener">GitHub</a>. 
Viel Spaß! <a href="https://lobid.org/gnd/1127162497" target="_blank" rel="noreferrer noopener">F.R.</a></div></body></html>
