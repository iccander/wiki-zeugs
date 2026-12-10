<?php
function quote($quote){return '"'.$quote.'"';
} 
function sparqlfeld($query){
    $opts=['http'=>['method'=>'GET','header'=>["Accept: application/sparql-results+json\r\nUser-Agent: QuickGND/1.0 (+https://github.com/iccander/wiki-zeugs)\r\n"],],];
    $response=file_get_contents('https://query-next.wikidata.org/sparql?query='.urlencode($query),false,stream_context_create($opts));
	if ($response === false) return [];
    return json_decode($response,true)['results']['bindings'] ?? [];
}
function sparql($query){
    return sparqlfeld($query.' LIMIT 1')[0] ?? null;
}
function jsonstring(string $URL) : ?string { 
	$ch=curl_init($URL);
	curl_setopt_array($ch,[CURLOPT_USERAGENT => 'QuickGND/1.1 (+https://github.com/iccander/wiki-zeugs)',
		CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_FOLLOWLOCATION => false]);
    if (($response=curl_exec($ch)) === false || curl_getinfo($ch,CURLINFO_HTTP_CODE) >= 400) return null;
	return $response;
}
function lobid($GND) {
	$url = "https://lobid.org/gnd/";
	if (is_string($GND)) $url.= rawurlencode($GND).".json";  // Einzelabfrage
	elseif (is_array($GND) && !empty($GND)) {  // Sammelabfrage
		$url.= 'search?'.http_build_query(['q'=>'gndIdentifier:('.implode(' OR ',$GND).')','format'=>'json','size'=>count($GND)]);
	} else return null;
	return json_decode(jsonstring($url),true);
}
?>
