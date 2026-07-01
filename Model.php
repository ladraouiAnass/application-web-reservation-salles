<?php 

function getCn(){	
	static $cn;
	if(!$cn) $cn= new PDO("mysql:host=localhost;dbname=ExamenSMI2022", "root", "");
	return $cn;
}

function getAllSalles(){
	return getCn()->query("select* from Salles")->fetchAll();
}

function isPossible($reservation) {
	/**	teste la disponibilité d'une salle $s
		pour une date $d et un créneau $c 
		retourn boolean 
	*/
	$Rq= getCn()->prepare("select count(*) from reservations where idSalle = ? and date = ? and creneau = ? and etat = 'Active'");
	$Rq->execute($reservation);
	return !($Rq->fetchColumn());	
}

function ajouterUserToken(array $t) {
	// insère un token dans la BD, (user est défint par son email)
	$Rq= getCn()->prepare("insert into userTokens (user,token, expire) values(?,?,?)");
	$Rq->execute($t);	
}

function getUserByToken($token){
	//retourne l'email correspondant à un token valide
	$Rq= getCn()->prepare("select user from userTokens where token = ? and Expire >= '" . Date("Y-m-d H:i:s")."'");
	$Rq->execute([$token]);
	return $Rq->fetchColumn();
}