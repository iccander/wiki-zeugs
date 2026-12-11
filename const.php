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
	'P13436'],	// Westphalian History person ID
	
	const SPRACHEN = [
	'tlh'=>'Q10134',    'zul'=>'Q10179',    'zun'=>'Q10188',    'zza'=>'Q10199',
    'lim'=>'Q102172',   'him'=>'Q10939493', 'san'=>'Q11059',    'lol'=>'Q112893',
    'bre'=>'Q12107',    'glv'=>'Q12175',    'cai'=>'Q12642598', 'sas'=>'Q1294047',
    'kho'=>'Q130224860','oto'=>'Q130372545','gsw'=>'Q131339',   'raj'=>'Q13196',
    'roh'=>'Q13199',    'rom'=>'Q13201',    'nyn'=>'Q13207',    'spa'=>'Q1321',
    'zap'=>'Q13214',    'zha'=>'Q13216',    'xho'=>'Q13218',    'ijo'=>'Q1322020',
    'udm'=>'Q13238',    'hsb'=>'Q13248',    'uig'=>'Q13263',    'sin'=>'Q13267',
    'sms'=>'Q13271',    'den'=>'Q13272',    'som'=>'Q13275',    'dsb'=>'Q13286',
    'sma'=>'Q13293',    'nah'=>'Q13300',    'nau'=>'Q13307',    'nav'=>'Q13310',
    'mic'=>'Q13321',    'min'=>'Q13324',    'mwl'=>'Q13330',    'moh'=>'Q13339',
    'mdf'=>'Q13343',    'bak'=>'Q13389',    'bih'=>'Q135305',   'kar'=>'Q1364815',
    'ara'=>'Q13955',    'kua'=>'Q1405077',  'fin'=>'Q1412',     'oci'=>'Q14185',
    'afr'=>'Q14196',    'epo'=>'Q143',      'cpp'=>'Q14507109', 'sco'=>'Q14549',
    'frm'=>'Q1473289',  'men'=>'Q1478672',  'frs'=>'Q149208',   'fra'=>'Q150',
    'fre'=>'Q150',      'nub'=>'Q1517194',  'hin'=>'Q1568',     'mar'=>'Q1571',
    'urd'=>'Q1617',     'cau'=>'Q169921',   'gon'=>'Q1775361',  'dum'=>'Q178806',
    'nqo'=>'Q18546266', 'eng'=>'Q1860',     'deu'=>'Q188',      'ger'=>'Q188',
    'pra'=>'Q192170',   'crp'=>'Q19682167', 'roa'=>'Q19814',    'ine'=>'Q19860',
    'alt'=>'Q1991779',  'btk'=>'Q1998595',  'tsi'=>'Q20085721', 'aus'=>'Q205143',
    'sog'=>'Q205979',   'mul'=>'Q20923490', 'dgr'=>'Q20979',    'gwi'=>'Q21057',
    'gem'=>'Q21200',    'und'=>'Q22282914', 'zxx'=>'Q22282939', 'mis'=>'Q22283016',
    'sla'=>'Q23526',    'chb'=>'Q2356431',  'paa'=>'Q236425',   'nia'=>'Q2407831',
    'gor'=>'Q2501174',  'nno'=>'Q25164',    'nob'=>'Q25167',    'fao'=>'Q25258',
    'afa'=>'Q25268',    'tat'=>'Q25285',    'cor'=>'Q25289',    'cel'=>'Q25293',
    'kal'=>'Q25355',    'nds'=>'Q25433',    'wen'=>'Q25442',    'ber'=>'Q25448',
    'tur'=>'Q256',      'kam'=>'Q2574767',  'oss'=>'Q2585922',  'osa'=>'Q2600085',
    'suk'=>'Q2638144',  'arw'=>'Q2655664',  'del'=>'Q2665761',  'fry'=>'Q27175',
    'ipk'=>'Q27183',    'ale'=>'Q27210',    'ath'=>'Q27475',    'day'=>'Q2760613',
    'ace'=>'Q27683',    'chp'=>'Q27692',    'apa'=>'Q27758',    'ady'=>'Q27776',
    'pro'=>'Q2779185',  'tli'=>'Q27792',    'aar'=>'Q27811',    'ain'=>'Q27969',
    'ypk'=>'Q27970',    'aka'=>'Q28026',    'hup'=>'Q28058',    'frr'=>'Q28224',
    'amh'=>'Q28244',    'anp'=>'Q28378',    'pon'=>'Q28422',    'rup'=>'Q29316',
    'ice'=>'Q294',      'isl'=>'Q294',      'asm'=>'Q29401',    'ast'=>'Q29507',
    'ava'=>'Q29561',    'ave'=>'Q29572',    'awa'=>'Q29579',    'iku'=>'Q29921',
    'myv'=>'Q29952',    'cmc'=>'Q2997506',  'ewe'=>'Q30005',    'gil'=>'Q30898',
    'gba'=>'Q3099986',  'lez'=>'Q31746',    'cpe'=>'Q31989',    'pal'=>'Q32063',
    'mno'=>'Q3217483',  'dar'=>'Q32332',    'div'=>'Q32656',    'ven'=>'Q32704',
    'dyu'=>'Q32706',    'vot'=>'Q32858',    'cho'=>'Q32979',    'dua'=>'Q33013',
    'bej'=>'Q33025',    'bal'=>'Q33049',    'bem'=>'Q33052',    'bla'=>'Q33060',
    'ban'=>'Q33070',    'hmn'=>'Q3307894',  'dzo'=>'Q33081',    'bas'=>'Q33093',
    'cos'=>'Q33111',    'bua'=>'Q33120',    'bat'=>'Q33136',    'bnt'=>'Q33146',
    'ter'=>'Q3314742',  'chk'=>'Q33161',    'bug'=>'Q33190',    'art'=>'Q33215',
    'ceb'=>'Q33239',    'bam'=>'Q33243',    'cus'=>'Q33248',    'chu'=>'Q33251',
    'cpf'=>'Q33260',    'cha'=>'Q33262',    'chy'=>'Q33265',    'bho'=>'Q33268',
    'nya'=>'Q33273',    'gay'=>'Q33286',    'gaa'=>'Q33287',    'fon'=>'Q33291',
    'fij'=>'Q33295',    'fil'=>'Q33298',    'hai'=>'Q33303',    'dra'=>'Q33311',
    'her'=>'Q33315',    'kac'=>'Q33332',    'chv'=>'Q33348',    'che'=>'Q33350',
    'crh'=>'Q33357',    'jpr'=>'Q33367',    'lug'=>'Q33368',    'chr'=>'Q33388',
    'cre'=>'Q33390',    'alg'=>'Q33392',    'iba'=>'Q33424',    'kut'=>'Q33434',
    'fur'=>'Q33441',    'ful'=>'Q33454',    'smn'=>'Q33462',    'kos'=>'Q33464',
    'fan'=>'Q33484',    'hat'=>'Q33491',    'kru'=>'Q33492',    'inh'=>'Q33509',
    'kbd'=>'Q33522',    'ira'=>'Q33527',    'kro'=>'Q33535',    'syc'=>'Q33538',
    'kaa'=>'Q33541',    'jav'=>'Q33549',    'kas'=>'Q33552',    'krl'=>'Q33557',
    'haw'=>'Q33569',    'kin'=>'Q33573',    'inc'=>'Q33577',    'ibo'=>'Q33578',
    'run'=>'Q33583',    'kha'=>'Q33584',    'kik'=>'Q33587',    'lun'=>'Q33607',
    'khi'=>'Q33614',    'hmo'=>'Q33617',    'iro'=>'Q33623',    'loz'=>'Q33628',
    'mnc'=>'Q33638',    'mak'=>'Q33643',    'kan'=>'Q33673',    'csb'=>'Q33690',
    'kon'=>'Q33702',    'ssa'=>'Q33705',    'krc'=>'Q33714',    'mag'=>'Q33728',
    'arn'=>'Q33730',    'myn'=>'Q33738',    'mkh'=>'Q337657',   'pau'=>'Q33776',
    'sid'=>'Q33786',    'niu'=>'Q33790',    'nyo'=>'Q33794',    'ori'=>'Q33810',
    'nep'=>'Q33823',    'nic'=>'Q33838',    'nap'=>'Q33845',    'pap'=>'Q33856',
    'orm'=>'Q33864',    'mni'=>'Q33868',    'nog'=>'Q33871',    'oji'=>'Q33875',
    'pag'=>'Q33879',    'nso'=>'Q33890',    'mun'=>'Q33892',    'ndo'=>'Q33900',
    'sme'=>'Q33947',    'sag'=>'Q33954',    'sat'=>'Q33965',    'scn'=>'Q33973',
    'srd'=>'Q33976',    'new'=>'Q33979',    'sal'=>'Q33985',    'srn'=>'Q33989',
    'sus'=>'Q33990',    'snd'=>'Q33997',    'sun'=>'Q34002',    'sna'=>'Q34004',
    'sel'=>'Q34008',    'smo'=>'Q34011',    'ssw'=>'Q34014',    'sad'=>'Q34016',
    'yap'=>'Q34029',    'sem'=>'Q34049',    'tvl'=>'Q34055',    'tgl'=>'Q34057',
    'tmh'=>'Q34065',    'tup'=>'Q34070',    'ton'=>'Q34094',    'tkl'=>'Q34097',
    'tyv'=>'Q34119',    'tir'=>'Q34124',    'tet'=>'Q34125',    'tah'=>'Q34128',
    'tig'=>'Q34129',    'tiv'=>'Q34131',    'tsn'=>'Q34137',    'tum'=>'Q34138',
    'tpi'=>'Q34159',    'lua'=>'Q34173',    'sio'=>'Q34181',    'was'=>'Q34198',
    'wln'=>'Q34219',    'sgn'=>'Q34228',    'iii'=>'Q34235',    'kok'=>'Q34239',
    'wol'=>'Q34257',    'bod'=>'Q34271',    'tib'=>'Q34271',    'war'=>'Q34279',
    'sah'=>'Q34299',    'yor'=>'Q34311',    'tso'=>'Q34327',    'sot'=>'Q34340',
    'ach'=>'Q34926',    'ada'=>'Q35141',    'chn'=>'Q35173',    'goh'=>'Q35218',
    'fro'=>'Q35222',    'ido'=>'Q35224',    'peo'=>'Q35225',    'bra'=>'Q35243',
    'eka'=>'Q35250',    'grb'=>'Q35257',    'sga'=>'Q35308',    'bin'=>'Q35375',
    'efi'=>'Q35377',    'bis'=>'Q35452',    'bik'=>'Q35455',    'ewo'=>'Q35459',
    'elx'=>'Q35470',    'grc'=>'Q35497',    'non'=>'Q35505',    'akk'=>'Q35518',
    'fat'=>'Q35570',    'nde'=>'Q35613',    'gez'=>'Q35667',    'hit'=>'Q35668',
    'kpe'=>'Q35673',    'got'=>'Q35722',    'man'=>'Q35772',    'mas'=>'Q35787',
    'ile'=>'Q35850',    'kab'=>'Q35853',    'grn'=>'Q35876',    'kmb'=>'Q35891',
    'ina'=>'Q35934',    'ilo'=>'Q35936',    'hil'=>'Q35978',    'mdr'=>'Q35995',
    'kau'=>'Q36094',    'mos'=>'Q36096',    'lam'=>'Q36098',    'mai'=>'Q36109',
    'mga'=>'Q36116',    'pam'=>'Q36121',    'kom'=>'Q36126',    'lus'=>'Q36147',
    'cop'=>'Q36155',    'lub'=>'Q36157',    'lad'=>'Q36196',    'kum'=>'Q36209',
    'mad'=>'Q36213',    'lin'=>'Q36217',    'mal'=>'Q36236',    'mah'=>'Q36280',
    'srr'=>'Q36284',    'nzi'=>'Q36337',    'jbo'=>'Q36350',    'kur'=>'Q36368',
    'mol'=>'Q36392',    'enm'=>'Q36395',    'mao'=>'Q36451',    'mri'=>'Q36451',
    'ell'=>'Q36510',    'gre'=>'Q36510',    'tem'=>'Q36613',    'snk'=>'Q36660',
    'pli'=>'Q36727',    'ota'=>'Q36730',    'phn'=>'Q36734',    'rar'=>'Q36745',
    'rap'=>'Q36746',    'nbl'=>'Q36785',    'sux'=>'Q36790',    'chg'=>'Q36831',
    'twi'=>'Q36850',    'yao'=>'Q36902',    'uga'=>'Q36928',    'vai'=>'Q36939',
    'wal'=>'Q36943',    'umb'=>'Q36983',    'vol'=>'Q36986',    'zen'=>'Q37005',
    'jrb'=>'Q37733',    'tut'=>'Q37845',    'afh'=>'Q384707',   'tog'=>'Q3847648',
    'lat'=>'Q397',      'nym'=>'Q4121131',  'nai'=>'Q4200688',  'ang'=>'Q42365',
    'sit'=>'Q45961',    'aym'=>'Q4627',     'map'=>'Q49228',    'kaw'=>'Q49341',
    'son'=>'Q505198',   'egy'=>'Q50868',    'abk'=>'Q5111',     'nwc'=>'Q5128301',
    'guj'=>'Q5137',     'por'=>'Q5146',     'que'=>'Q5218',     'mus'=>'Q523014',
    'jpn'=>'Q5287',     'dak'=>'Q530384',   'luo'=>'Q5414796',  'sai'=>'Q54801970',
    'doi'=>'Q5583349',  'lui'=>'Q56236',    'mwr'=>'Q56312',    'smj'=>'Q56322',
    'arp'=>'Q56417',    'smi'=>'Q56463',    'din'=>'Q56466',    'hau'=>'Q56475',
    'shn'=>'Q56482',    'byn'=>'Q56491',    'car'=>'Q56611',    'sam'=>'Q56612',
    'cad'=>'Q56756',    'xal'=>'Q56959',    'pan'=>'Q58635',    'pus'=>'Q58680',
    'tam'=>'Q5885',     'wak'=>'Q60069',    'zbl'=>'Q609817',   'ita'=>'Q652',
    'hrv'=>'Q6654',     'cat'=>'Q7026',     'arc'=>'Q7079491',  'phg'=>'Q7187109',
    'dut'=>'Q7411',     'nld'=>'Q7411',     'tai'=>'Q749720',   'zgh'=>'Q7598268',
    'rus'=>'Q7737',     'swa'=>'Q7838',     'chi'=>'Q7850',     'zho'=>'Q7850',
    'ron'=>'Q7913',     'rum'=>'Q7913',     'bul'=>'Q7918',     'mlg'=>'Q7930',
    'fiu'=>'Q79890',    'bai'=>'Q806005',   'bad'=>'Q806234',   'znd'=>'Q8066072',
	'pol'=>'Q809',      'tel'=>'Q8097',     'geo'=>'Q8108',     'kat'=>'Q8108',
	'gmh'=>'Q837985',   'yid'=>'Q8641',     'alb'=>'Q8748',     'sqi'=>'Q8748',
	'baq'=>'Q8752',     'eus'=>'Q8752',     'arg'=>'Q8765',     'arm'=>'Q8785',
	'hye'=>'Q8785',     'ukr'=>'Q8798',     'cnr'=>'Q8821',     'swe'=>'Q9027',
	'dan'=>'Q9035',     'nor'=>'Q9043',     'ltz'=>'Q9051',     'ces'=>'Q9056',
	'cze'=>'Q9056',     'slk'=>'Q9058',     'slo'=>'Q9058',     'slv'=>'Q9063',
	'hun'=>'Q9067',     'est'=>'Q9072',     'lav'=>'Q9078',     'lit'=>'Q9083',
	'bel'=>'Q9091',     'gle'=>'Q9142',     'mlt'=>'Q9166',     'fas'=>'Q9168',
	'per'=>'Q9168',     'kor'=>'Q9176',     'vie'=>'Q9199',     'khm'=>'Q9205',
	'lao'=>'Q9211',     'tha'=>'Q9217',     'bur'=>'Q9228',     'mya'=>'Q9228',
	'may'=>'Q9237',     'msa'=>'Q9237',     'ind'=>'Q9240',     'mon'=>'Q9246',
	'kaz'=>'Q9252',     'kir'=>'Q9255',     'tgk'=>'Q9260',     'uzb'=>'Q9264',
	'tuk'=>'Q9267',     'heb'=>'Q9288',     'aze'=>'Q9292',     'mac'=>'Q9296',
	'mkd'=>'Q9296',     'srp'=>'Q9299',     'bos'=>'Q9303',     'glg'=>'Q9307',
	'cym'=>'Q9309',     'wel'=>'Q9309',     'gla'=>'Q9314',     'phi'=>'Q947858',
	'ben'=>'Q9610',     'chm'=>'Q973685'];
?>
