<?php
const
	TAGGENAU='T00:00:00Z/11', JAHRGENAU='-00-00T00:00:00Z/9',
	
	MALE='Q6581097', FEMALE='Q6581072',  // P21
	
	BOYSNAME  = 'Q12308941', GIRLSNAME = 'Q11879590',
	
	FAMILYMAP = [
    'OMAOPA'		  =>[MALE=>'Q9238344', FEMALE=>'Q9235758'],
    'ONKELTANTE'	  =>[MALE=>'Q76557',   FEMALE=>'Q76507'],
    'ENKEL'			  =>[MALE=>'Q11921506',FEMALE=>'Q19756330'],
    'NICHTENEFFE'	  =>[MALE=>'Q15224724',FEMALE=>'Q3403377'],
    'COUSIN'		  =>[MALE=>'Q57832810',FEMALE=>'Q57832811'],
    'SCHWAGER'		  =>[MALE=>'Q2914212', FEMALE=>'Q3238556'],
    'SCHWIEGERKIND'	  =>[MALE=>'Q3752578', FEMALE=>'Q18489480'],
    'SCHWIEGERELTERN' =>[MALE=>'Q13204680',FEMALE=>'Q723868'],
    'STIEFKIND'		  =>[MALE=>'Q4346792', FEMALE=>'Q19822354'],
    'STIEFGESCHWISTER'=>[MALE=>'Q20746702',FEMALE=>'Q20746713'],
    'ADOPTIVELTERN'	  =>[MALE=>'Q61740757',FEMALE=>'Q61740758'],
    'ADOPTIVKIND'	  =>[MALE=>'Q20746725',FEMALE=>'Q20746728']],
    
    VERWANDTE = 'P1038',
    
    PROPERTIES=['placeOfBirth'=>'P19',
	'placeOfDeath'=>'P20',
	'placeOfActivity'=>'P937',
	'titleOfNobility'=>'P97',
	'professionOrOccupation'=>'P106', //z.B. https://lobid.org/gnd/13732569X
	'fieldOfStudy'=>'P812',  //z.B. https://lobid.org/gnd/1311448969
	'fieldOfActivity'=>'P101', 
	'hasChild'=>'P40', // z.B. https://lobid.org/gnd/1136749489
	'hasSibling'=>'P3373',
	'hasHalfSibling'=>'P3373', // in Wikidata regulär unter Geschwister
	'hasSpouse'=>'P26',
	'professionalRelationship'=>'P1327',
	'hasColleague'=>'P1327',  // same, https://d-nb.info/standards/elementset/agrelon#hasColleague
	'hasBusinessPartner'=>'P1327',
	'hasEmployer'=>'P108',
	'memberOf'=>'P463',
	'acquaintanceshipOrFriendship'=>'P3342', // https://lobid.org/gnd/135461710X
	'hasFriend'=>'P3342',  // same, https://d-nb.info/standards/elementset/agrelon#hasFriend
	'memberOfTheFamily'=>'P53',
	'relatedWork'=>'P800', // bedeutendes Werk (P800) = relevantes wissenschaftliches oder künstlerisches Werk des Subjekts
	'playedInstrument'=>'P1303',  // https://d-nb.info/standards/elementset/gnd#playedInstrument
	'affiliation'=>'P463', // hier hatte ich urspr. P1416, zu P463 (Mitglied von) 
	'hasAssociate'=>'P463',// geändert, da P1416 bei Wikidata-Personen selten genutzt wird.
	'relatedCorporateBody'=>'P1416', //same, https://d-nb.info/standards/elementset/gnd#relatedCorporateBody
	'hasTeacher'=>'P1066', // WD: student of, https://d-nb.info/standards/elementset/agrelon#hasTeacher 
	'hasStudent'=>'P802', // https://d-nb.info/standards/elementset/agrelon#hasStudent
	'functionOrRole'=>'P39',
	'hasParent'=>'ELTERN', //https://lobid.org/gnd/11871791X
	'hasAuntUncle'=>'ONKELTANTE', // Q in 'P1038' erforderlich --> $family;   https://www.wikidata.org/wiki/Property:P1039
	'hasGrandParent'=>'OMAOPA', // https://lobid.org/gnd/118842269.json
	'hasNieceNephew'=>'NICHTENEFFE',
	'hasGrandChild'=>'ENKEL',
	'hasCousin'=>'COUSIN',
	'hasSiblingInlaw'=>'SCHWAGER',
	'hasChildInlaw'=>'SCHWIEGERKIND',
	'hasParentInlaw'=>'SCHWIEGERELTERN',
	'hasStepParent'=>'P3448',
	'hasStepChild'=>'STIEFKIND',
    'hasStepSibling'=>'STIEFGESCHWISTER',
    'hasAdoptiveParent'=>'ADOPTIVELTERN',
    'hasAdoptiveChild'=>'ADOPTIVKIND',
	'hasGodParent'=>'P1290', // Taufpate
	'familialRelationship'=>VERWANDTE], // Sammelbecken nicht diversifizierter Familienangehöriger
    
    DEGREES = [ // https://de.wikipedia.org/wiki/Liste_akademischer_Grade_(Deutschland)
    'Dr.med.dent.'=>'Q12198834', // vom speziellen zum allgemeinen
    'Dr.med.vet.'=>'Q1862897',
    'Dr.med.'=>'Q913404', 'Dr.rer.medic.'=>'Q913404', 'Dr.rer.med.'=>'Q913404', 'Dr.sc.med.'=>'Q913404', 'Dr.sc.hum.'=>'Q913404',
    'Dr.rer.nat.'=>'Q503765',
    'Dr.phil.nat.'=>'Q503765',
    'Dr.-Ing.'=>'Q1253774', 'Dr.Ing.'=>'Q1253774',
    'Dr.phil.'=>'Q46996674',
    'Dr.beiderRechte'=>'Q2754873', 'DoktorbeiderRechte'=>'Q2754873',
    'Dr.iur.'=>'Q959320', 'Dr.jur.'=>'Q959320',
    'Dr.rer.pol.'=>'Q11408904',
    'Dr.oec.'=>'Q11408904',
    'Dr.agr.'=>'Q11408914', 'Dr.sc.agr.'=>'Q11408914',
    'Dr.sc.techn.'=>'Q17281125',
    'Dr.sc.'=>'Q2248352',
    'Dr.theol.'=>'Q1233889',
    'PhD'=>'Q752297', 'Ph.D.'=>'Q752297',
    'Dr.'=>'Q849697', 'Doktor'=>'Q849697',
    'Dipl.-Ing.'=>'Q25929244', 'Dipl.Ing.'=>'Q25929244', // Nicht-Doktorgrade
    'Mag.'=>'Q1589434',
    'MasterofLaws'=>'Q754848', 'LL.M.'=>'Q754848',
    'MasterofBusinessAdministration'=>'Q191701', 'MBA'=>'Q191701', 'M.B.A.'=>'Q191701',
    'Master'=>'Q183816'],
    
    GNDPORTALE = [ // aus lobid-sameAs, mit GND in Wikidata, auch wenn in sameAs tlw. als direkte Biografie-URLs
	'kalliope-verbund.info'          =>'P9964',  
	'deutsche-digitale-bibliothek.de'=>'P13049',
	'lagis-hessen'                   =>'P13226',
	'deutsche-biographie.de'         =>'P7902',
	'portraitindex.de'               =>'P14608',
	'judaicalink.org'                =>'P13183',
	'rppd.lobid.org'                 =>'P8748',
	'saebi.isgv.de'                  =>'P1710',
	'frankfurter-personenlexikon.de' =>'P8044',
	'westfaelische-geschichte.de'    =>'P13436',
	'leo-bw.de'                      =>'P14927'],
	
	SORTIERUNG = [ // nach https://www.wikidata.org/wiki/MediaWiki:Wikibase-SortedProperties
	'Dde',		// Beschreibung (dt.)
	'Ade',		// Alias (dt.)
	'P21',		// Geschlecht
	'P735',		// Vorname
	'P734',		// Familienname
	'P97',		// Adelstitel
	'P742',		// Pseudonym
	'P569',		// Geburtsdatum
	'P19',		// Geburtsort
	'P570',		// Sterbedatum
	'P20',		// Sterbeort
	'P22',		// Vater
	'P25',		// Mutter
	'P3448',	// Stiefelternteil
	'P3373',	// Geschwister
	'P26',		// Ehepartner
	'P40',		// Kind
	'OMAOPA',	// Großeltern (wird zu P1038 + P1039) ...
	'ONKELTANTE',  // ...	
	'NICHTENEFFE', // ...
	'ENKEL',
    'COUSIN',
    'SCHWAGER',  	
    'SCHWIEGERKIND',
    'SCHWIEGERELTERN',
    'STIEFKIND',
    'STIEFGESCHWISTER',
    'ADOPTIVELTERN',
    'ADOPTIVKIND',
	'P1038',	// Verwandter (sonstige)
	'P53',		// Familie
	'P1290',	// Taufpate
	'P3342',	// bedeutende Person (Freundschaft/Bekanntschaft)
	'P1412',	// gesprochene, geschriebene oder gebärdete Sprachen
	'P106',		// Tätigkeit
	'P101',		// Arbeitsgebiet
	'P108',		// Arbeitgeber
	'P39',		// ausgeübtes Amt oder Position
	'P512',		// akademischer Grad
	'P812',		// Studienfach
	'P1066',	// Schüler von
	'P802',		// Schüler
	'P937',		// Wirkungsort
	'P1317',	// Floruit / Wirkungszeit
	'P2031',	// Beginn der Wirkungszeit
	'P2032',	// Ende der Wirkungszeit
	'P1416',	// Affiliation / Zugehörigkeit
	'P1327',	// Geschäfts- oder Sportpartner
	'P1303',	// gespieltes Instrument
	'P800',		// bedeutendes Werk
	'P463',		// Mitglied von
	'P973',		// beschrieben in URL
	'P214',		// VIAF-Kennung
	'P213',		// ISNI
	'P227',		// GND-Kennung
	'P13049',	// DDB-Personen-ID
	'P9964',	// Kalliope-Verbund-ID
	'P13226',	// Hessian Biography person ID
	'P2639',	// Filmportal ID
	'P14927',	// LEO-BW person (GND) ID
	'P496',		// ORCID-ID
	'P13436'];	// Westphalian History person ID
?>
