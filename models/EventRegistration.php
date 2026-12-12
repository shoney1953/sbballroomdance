<?php
class EventRegistration {
    // DB stuff
    private $conn;
    private $table = 'eventregistration';

    public $id;
    public $firstname;
    public $lastname;
    public $eventid;
    public $email;
    public $dateregistered;
    public $modifieddate;
    public $eventname;
    public $eventdate;
    public $eventtype;
    public $orgemail;
    public $userid;
    public $message;
    public $paid;
    public $ddattenddinner;
    public $ddattenddance;
    public $mealchoice;
    public $dietaryrestriction;
    public $registeredby;
    public $modifiedby;
    public $cornhole;
    public $softball;
    public $paidonline;
    public $mealname;
    public $mealdescription;
    public $dwop;
    public $numhotdogs;
    public $numhdbuns;
    public $numhamburgers;
    public $numhbbuns;
    public $vegetarian;
    public $guest;
    public $stripecheckout;

    // Constructor with DB
    public function __construct($db) {
      $this->conn = $db;
    }

    // Get Danceevents
    public function read() {
    
      $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
      c.orgemail as orgemail,
      r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
      r.registeredby, r.cornhole, r.softball, r.mealchoice,
      r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
      r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
      r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
      r.paidonline, m.mealname as mealname,
      r.mealchoice, r.dietaryrestriction, c.eventtype as eventtype
      FROM ' . $this->table . ' r
      LEFT JOIN
        events c ON r.eventid = c.id
      LEFT JOIN
         dinnermealchoices m on r.mealchoice = m.id
      ORDER BY
        c.eventdate, r.eventid, r.lastname, r.firstname, r.dateregistered';


      // Prepare statement
      $stmt = $this->conn->prepare($query);

      // Execute query
      $stmt->execute();

      return $stmt;
    }

    // Get Single Danceevent
    public function read_single() {
    
          $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
          c.orgemail as orgemail,
          r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
          r.registeredby, r.cornhole, r.softball, r.mealchoice,
          r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
           r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
             r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
          r.paidonline,  m.mealname as mealname, m.mealdescription as mealdescription,
          r.mealchoice, r.dietaryrestriction, c.eventtype as eventtype
          FROM ' . $this->table . ' r
          LEFT JOIN
            events c ON r.eventid = c.id
          LEFT JOIN
            dinnermealchoices m on r.mealchoice = m.id
          WHERE
            r.id = ?
          LIMIT 0,1';
  
          // Prepare statement
          $stmt = $this->conn->prepare($query);

          // Bind ID
          $stmt->bindParam(1, $this->id);

          // Execute query
          $stmt->execute();

          $row = $stmt->fetch(PDO::FETCH_ASSOC);

          // Set properties
          if ($row) {
          $this->firstname = $row['firstname'];
          $this->lastname = $row['lastname'];
          $this->eventid = $row['eventid'];
          $this->userid = $row['userid'];
          $this->eventname = $row['eventname'];
          $this->eventdate = $row['eventdate'];
          $this->eventtype = $row['eventtype'];
          $this->orgemail = $row['orgemail'];
          $this->email = $row['email'];
          $this->dateregistered = $row['dateregistered'];
          $this->modifieddate = $row['modifieddate'];
          $this->paid = $row['paid'];
          $this->message = $row['message'];
          $this->ddattenddinner = $row['ddattenddinner'];
          $this->ddattenddance = $row['ddattenddance'];
          $this->mealchoice = $row['mealchoice'];
          $this->dietaryrestriction = $row['dietaryrestriction'];
          $this->registeredby = $row['registeredby'];
           $this->modifiedby = $row['modifiedby'];
          $this->cornhole = $row['cornhole'];
          $this->softball = $row['softball'];
          $this->paidonline = $row['paidonline'];
          $this->mealname = $row['mealname'];
          $this->dwop = $row['dwop'];
          $this->numhotdogs = $row['numhotdogs'];
          $this->numhdbuns = $row['numhdbuns'];
          $this->numhamburgers = $row['numhamburgers'];
          $this->numhbbuns = $row['numhbbuns'];
          $this->vegetarian = $row['vegetarian'];
          $this->guest = $row['guest'];
          $this->stripecheckout = $row['stripecheckout'];
          return true;
          }
          return false;

    }
// Get reg by userid
public function read_ByUserid($userid) {
      
    // Create query
    // $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1'; 
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.orgemail as orgemail, c.eventregend as eventregend, 
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby, r.cornhole, r.softball, 
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.paidonline,  m.mealname as mealname,
    r.mealchoice, r.dietaryrestriction, c.eventtype as eventtype
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.userid = :userid 
    ORDER BY 
      c.eventdate DESC, r.eventid, r.lastname, r.firstname';
 

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('userid', $userid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEmail($email) {
      
    // Create query
    // $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1'; 
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, 
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.paidonline, 
    r.mealchoice, r.dietaryrestriction
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.email = :email 
    ORDER BY 
      c.eventdate DESC, r.eventid, r.lastname, r.firstname';
 
  
  
    // Prepare statement
    $stmt = $this->conn->prepare($query);
  
    // Bind ID
    $stmt->bindParam('email', $email);
  
    // Execute query
    $stmt->execute();
  
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
  
    return $stmt;
  }
 
  public function read_ByEventId($eventid) {
      

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.eventid, r.lastname, r.firstname';
 
 

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdRegDate($eventid) {
      

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.dateregistered DESC, r.lastname, r.firstname';
 


    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdPaid($eventid) {
      

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.paid, r.lastname, r.firstname';
 


    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdMeal($eventid) {
      

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      mealname, r.lastname, r.firstname';
 


    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdModDate($eventid) {
      

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.modifieddate DESC, r.lastname, r.firstname';
 


    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdAttendDinner($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.ddattenddinner, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdFirstName($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.firstname, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdLastName($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.lastname, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdEmail($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.email, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdCornHole($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.cornhole DESC, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdSoftBall($eventid) {
     
    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid 
    ORDER BY 
      r.softball DESC, r.lastname, r.firstname';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);

    // Execute query
    $stmt->execute();

    return $stmt;

}
public function read_ByEventIdRegBy($eventid, $registeredby) {
  

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
    r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
    r.registeredby,  r.cornhole, r.softball, r.paidonline,
    r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
    r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
    r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
    r.mealchoice, r.dietaryrestriction, m.mealname as mealname
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      r.eventid = :eventid and r.registeredby = :registeredby and r.guest > 0
    ORDER BY 
      r.eventid, r.lastname, r.firstname';
 
 

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);
    $stmt->bindParam('registeredby', $registeredby);

    // Execute query
    $stmt->execute();

    return $stmt;

}
  public function read_ByEventIdUser($eventid, $userid) {

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
     r.id, r.eventid, r.userid, r.mealchoice, r.dietaryrestriction,
     r.dateregistered, r.registeredby, r.paid, r.paidonline, r.ddattenddinner,
     r.modifiedby, r.modifieddate,
     r.cornhole, r.softball, r.dwop, r.guest, r.stripecheckout,
     r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
     m.mealname as mealname, m.mealdescription as mealdescription
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      (r.eventid = :eventid) AND (r.userid = :userid)
      LIMIT 0,1';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);
    $stmt->bindParam('userid', $userid);
    // Execute query
 
    $stmt->execute();


       $row = $stmt->fetch(PDO::FETCH_ASSOC);

          // Set properties
          if ($row) {
          $this->id = $row['id'];
          $this->eventid = $row['eventid'];
          $this->userid = $row['userid'];
          $this->mealchoice = $row['mealchoice'];
          $this->eventname = $row['eventname'];
          $this->eventtype = $row['eventtype'];
          $this->eventdate = $row['eventdate'];
          $this->orgemail = $row['orgemail'];
          $this->dietaryrestriction = $row['dietaryrestriction'];
          $this->ddattenddinner = $row['ddattenddinner'];
          $this->dateregistered = $row['dateregistered'];
          $this->registeredby = $row['registeredby'];
          $this->modifieddate = $row['modifieddate'];
          $this->modifiedby = $row['modifiedby'];
          $this->paid = $row['paid'];
          $this->paidonline = $row['paidonline'];
          $this->mealdescription = $row['mealdescription'];
          $this->mealname = $row['mealname'];
          $this->cornhole = $row['cornhole'];
          $this->softball = $row['softball'];
          $this->dwop = $row['dwop'];
           $this->numhotdogs = $row['numhotdogs'];
          $this->numhdbuns = $row['numhdbuns'];
          $this->numhamburgers = $row['numhamburgers'];
          $this->numhbbuns = $row['numhbbuns'];
          $this->vegetarian = $row['vegetarian'];
          $this->guest = $row['guest'];
           $this->stripecheckout = $row['stripecheckout'];
          return true;
          }
          return false;

}
 public function read_ByEventIdVisitor($eventid, $email) {

    $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
    c.eventtype as eventtype, c.orgemail as orgemail,
     r.id, r.eventid, r.userid, r.mealchoice, r.dietaryrestriction,
     r.dateregistered, r.registeredby, r.paid, r.paidonline, r.ddattenddinner,
     r.cornhole, r.softball, r.dwop, r.guest, r.stripecheckout,
     r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
     r.modifiedby, r.modifieddate,
     m.mealname as mealname, m.mealdescription as mealdescription
    FROM ' . $this->table . ' r
    LEFT JOIN
      events c ON r.eventid = c.id
    LEFT JOIN
      dinnermealchoices m on r.mealchoice = m.id
    WHERE
      (r.eventid = :eventid) AND (r.email = :email)
      LIMIT 0,1';

    // Prepare statement
    $stmt = $this->conn->prepare($query);

    // Bind ID
    $stmt->bindParam('eventid', $eventid);
    $stmt->bindParam('email', $email);
    // Execute query
 
    $stmt->execute();

       $row = $stmt->fetch(PDO::FETCH_ASSOC);

          // Set properties
          if ($row) {
          $this->id = $row['id'];
          $this->eventid = $row['eventid'];
          $this->userid = $row['userid'];
          $this->mealchoice = $row['mealchoice'];
          $this->eventname = $row['eventname'];
          $this->eventtype = $row['eventtype'];
          $this->eventdate = $row['eventdate'];
          $this->orgemail = $row['orgemail'];
          $this->dietaryrestriction = $row['dietaryrestriction'];
          $this->ddattenddinner = $row['ddattenddinner'];
          $this->dateregistered = $row['dateregistered'];
          $this->registeredby = $row['registeredby'];
          $this->modifieddate = $row['modifieddate'];
          $this->modifiedby = $row['modifiedby'];
          $this->paid = $row['paid'];
          $this->paidonline = $row['paidonline'];
          $this->mealdescription = $row['mealdescription'];
          $this->mealname = $row['mealname'];
          $this->cornhole = $row['cornhole'];
          $this->softball = $row['softball'];
          $this->dwop = $row['dwop'];
           $this->numhotdogs = $row['numhotdogs'];
          $this->numhdbuns = $row['numhdbuns'];
          $this->numhamburgers = $row['numhamburgers'];
          $this->numhbbuns = $row['numhbbuns'];
          $this->vegetarian = $row['vegetarian'];
          $this->guest = $row['guest'];
            $this->stripecheckout = $row['stripecheckout'];
          return true;
          }
          return false;

}
public function read_ByEventIdDinner($eventid) {
      

  $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
  c.eventtype as eventtype, c.orgemail as orgemail,
  r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
  r.registeredby,  r.cornhole, r.softball, r.paidonline,
  r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
  r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
     r.numhotdogs, r.numhdbuns, r.numhamburgers, r.numhbbuns, r.vegetarian,
  r.mealchoice, r.dietaryrestriction, m.mealname as mealname
  FROM ' . $this->table . ' r
  LEFT JOIN
    events c ON r.eventid = c.id
  LEFT JOIN
    dinnermealchoices m on r.mealchoice = m.id
  WHERE
    r.eventid = :eventid 
  ORDER BY 
    r.ddattenddinner, r.lastname, r.firstname';

  // Prepare statement
  $stmt = $this->conn->prepare($query);

  // Bind ID
  $stmt->bindParam('eventid', $eventid);

  // Execute query
  $stmt->execute();

  return $stmt;

}
public function read_ByMealID($mealid) {
      

  $query = 'SELECT c.eventname as eventname, c.eventdate as eventdate,
  c.eventtype as eventtype, c.orgemail as orgemail,
  r.id, r.eventid, r.firstname, r.lastname, r.email, r.dateregistered,
  r.registeredby,  r.cornhole, r.softball, r.paidonline,
  r.modifiedby, r.modifieddate, r.dwop, r.guest, r.stripecheckout,
  r.userid, r.paid, r.message, r.ddattenddinner, r.ddattenddance,
  r.mealchoice, r.dietaryrestriction, m.mealname as mealname
  FROM ' . $this->table . ' r
  LEFT JOIN
    events c ON r.eventid = c.id
  LEFT JOIN
    dinnermealchoices m on r.mealchoice = m.id
  WHERE
    r.mealchoice = :mealid 
  ORDER BY 
    r.ddattenddinner DESC, r.lastname, r.firstname';

  // Prepare statement
  $stmt = $this->conn->prepare($query);

  // Bind ID
  $stmt->bindParam('mealid', $mealid);

  // Execute query
  $stmt->execute();

  return $stmt;

}
public function checkDuplicate($email,$eventid) {
      
  // Create query
  // $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1'; 

  $query = 'SELECT  * FROM ' . $this->table . 
    ' WHERE email = :email  AND eventid = :eventid LIMIT 0,1';

  // Prepare statement
  $stmt = $this->conn->prepare($query);


  // Bind ID
  $stmt->bindParam('email', $email);
  $stmt->bindParam('eventid', $eventid);
    // Execute query
    $stmt->execute();

  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
    return true;
  }

return false;

}
// Get reg by userid
public function readLike($eventid, $search) {

  // Create query
  // $query = 'SELECT * FROM ' . $this->table . ' WHERE id = ? LIMIT 0,1'; 
  $query = 'SELECT 
  id, eventid, firstname, lastname, email, dateregistered, registeredby,
  userid, paid, message, ddattenddinner, ddattenddance,
  modifieddate, modifiedby, dwop, guest, stripecheckout,
  numhotdogs, numhdbuns, numhamburgers, numhbbuns, vegetarian,
  mealchoice, dietaryrestriction,
  cornhole, softball, paidonline

  FROM ' . $this->table . ' 
  
  WHERE
    eventid = :eventid AND
    (firstname LIKE :search1 OR
    lastname LIKE :search2 OR
    email LIKE :search3)
  ORDER BY 
      lastname, firstname';


  // Prepare statement
  $stmt = $this->conn->prepare($query);

  // Bind ID
  $stmt->bindParam('eventid', $eventid);
  $stmt->bindParam('search1', $search);
  $stmt->bindParam('search2', $search);
  $stmt->bindParam('search3', $search);

  // Execute query
  $stmt->execute();

  return $stmt;

}
  
    // Create Danceevent
    public function create() {
          // Create query
      
          $query = 'INSERT INTO ' . $this->table . 
          ' SET firstname = :firstname, lastname = :lastname, email = :email,
          userid = :userid, paid = :paid, message = :message,
          ddattenddinner = :ddattenddinner,
          registeredby = :registeredby,
          cornhole = :cornhole,
          softball = :softball,
          mealchoice = :mealchoice,
          paidonline = :paidonline,
          numhotdogs = :numhotdogs,
          numhdbuns = :numhdbuns,
          numhamburgers = :numhamburgers,
          numhbbuns = :numhbbuns,
          vegetarian = :vegetarian,
          dietaryrestriction = :dietaryrestriction,
          dwop = :dwop,
          guest = :guest,
          stripecheckout = :stripecheckout,
          eventid = :eventid';

          // Prepare statement
          $stmt = $this->conn->prepare($query);

          // Clean data
          $this->firstname = htmlspecialchars(strip_tags($this->firstname));
          $this->lastname = htmlspecialchars(strip_tags($this->lastname));
          $this->eventid = htmlspecialchars(strip_tags($this->eventid));
          $this->userid = htmlspecialchars(strip_tags($this->userid));
          $this->email = htmlspecialchars(strip_tags($this->email));
          $this->message = htmlspecialchars(strip_tags($this->message));
          $this->registeredby = htmlspecialchars(strip_tags($this->registeredby));
          // $this->mealchoice = htmlspecialchars(strip_tags($this->mealchoice));
          $this->dietaryrestriction = 
             htmlspecialchars(strip_tags($this->dietaryrestriction));


          // Bind data
          $stmt->bindParam(':firstname', $this->firstname);
          $stmt->bindParam(':lastname', $this->lastname);
          $stmt->bindParam(':eventid', $this->eventid);
          $stmt->bindParam(':userid', $this->userid);
          $stmt->bindParam(':email', $this->email);
          $stmt->bindParam(':paid', $this->paid);
          $stmt->bindParam(':cornhole', $this->cornhole);
          $stmt->bindParam(':softball', $this->softball);
          $stmt->bindParam(':ddattenddinner', $this->ddattenddinner);
          $stmt->bindParam(':dietaryrestriction', $this->dietaryrestriction);
          $stmt->bindParam(':registeredby', $this->registeredby);
          $stmt->bindParam(':mealchoice', $this->mealchoice);
          $stmt->bindParam(':message', $this->message);
          $stmt->bindParam(':paidonline', $this->paidonline);
          $stmt->bindParam(':dwop', $this->dwop);
          $stmt->bindParam(':numhotdogs', $this->numhotdogs);
          $stmt->bindParam(':numhdbuns', $this->numhdbuns);
           $stmt->bindParam(':numhamburgers', $this->numhamburgers);
          $stmt->bindParam(':numhbbuns', $this->numhbbuns);
            $stmt->bindParam(':vegetarian', $this->vegetarian);
                  $stmt->bindParam(':guest', $this->guest);
                             $stmt->bindParam(':stripecheckout', $this->stripecheckout);
          // Execute query
          if($stmt->execute()) {
            return true;
      }

      return false;
    }

    // Updateregistered Danceevent
    public function update() {
     
          // Create query
          $query = 'UPDATE ' . $this->table . 
          ' SET firstname = :firstname, lastname = :lastname, email = :email,
          userid = :userid, paid = :paid, message = :message,
          cornhole = :cornhole, softball = :softball, mealchoice = :mealchoice,
          ddattenddinner = :ddattenddinner, ddattenddance = :ddattenddance, 
          dietaryrestriction = :dietaryrestriction,
          dwop = :dwop, guest = :guest,
           numhotdogs = :numhotdogs,
          numhdbuns = :numhdbuns,
          numhamburgers = :numhamburgers,
          numhbbuns = :numhbbuns,
          vegetarian = :vegetarian,
          modifiedby = :modifiedby, modifieddate = NOW(),
          eventid = :eventid  WHERE id = :id';
    

          // Prepare statement
          $stmt = $this->conn->prepare($query);

          // Clean data
          $this->firstname = htmlspecialchars(strip_tags($this->firstname));
          $this->lastname = htmlspecialchars(strip_tags($this->lastname));
          $this->eventid = htmlspecialchars(strip_tags($this->eventid));
          $this->userid = htmlspecialchars(strip_tags($this->userid));
          $this->email = htmlspecialchars(strip_tags($this->email));
          $this->message = htmlspecialchars(strip_tags($this->message));
          // $this->mealchoice = htmlspecialchars(strip_tags($this->mealchoice));
          if ($this->dietaryrestriction !== NULL) {
            $this->dietaryrestriction = 
                  htmlspecialchars(strip_tags($this->dietaryrestriction));
          }
    


          // Bind data
          $stmt->bindParam(':id', $this->id);
          $stmt->bindParam(':firstname', $this->firstname);
          $stmt->bindParam(':lastname', $this->lastname);
          $stmt->bindParam(':eventid', $this->eventid);
          $stmt->bindParam(':userid', $this->userid);
          $stmt->bindParam(':email', $this->email);
          $stmt->bindParam(':paid', $this->paid);
          $stmt->bindParam(':cornhole', $this->cornhole);
          $stmt->bindParam(':softball', $this->softball);
          $stmt->bindParam(':ddattenddinner', $this->ddattenddinner);
          $stmt->bindParam(':ddattenddance', $this->ddattenddance);
          $stmt->bindParam(':dietaryrestriction', $this->dietaryrestriction);
          $stmt->bindParam(':mealchoice', $this->mealchoice);
          $stmt->bindParam(':message', $this->message);
          $stmt->bindParam(':modifiedby', $this->modifiedby);
          $stmt->bindParam(':dwop', $this->dwop);
          $stmt->bindParam(':numhotdogs', $this->numhotdogs);
          $stmt->bindParam(':numhdbuns', $this->numhdbuns);
          $stmt->bindParam(':numhamburgers', $this->numhamburgers);
          $stmt->bindParam(':numhbbuns', $this->numhbbuns);
           $stmt->bindParam(':vegetarian', $this->vegetarian);
    
           $stmt->bindParam(':guest', $this->guest);

          // Execute query
          if($stmt->execute()) {
            return true;
          }

          // Print error if something goes wrong
          printf("Error: %s.\n", $stmt->error);

          return false;
    }
    
    public function updateBBQEventReg() {
      // Create query
      $query = 'UPDATE ' . $this->table . 

 
      ' SET cornhole = :cornhole, softball = :softball, ddattenddinner = :ddattenddinner,
        modifiedby = :modifiedby, modifieddate = NOW(), 
          numhotdogs = :numhotdogs,
          numhdbuns = :numhdbuns,
          numhamburgers = :numhamburgers,
          numhbbuns = :numhbbuns,
          vegetarian = :vegetarian, 
          dietaryrestriction = :dietaryrestriction
          WHERE id = :id';

      // Prepare statement
      $stmt = $this->conn->prepare($query);

      // Bind data
      $stmt->bindParam(':id', $this->id);

      $stmt->bindParam(':ddattenddinner', $this->ddattenddinner);

  
      $stmt->bindParam(':cornhole', $this->cornhole);
      $stmt->bindParam(':softball', $this->softball);
      $stmt->bindParam(':modifiedby', $this->modifiedby);
      $stmt->bindParam(':numhotdogs', $this->numhotdogs);
      $stmt->bindParam(':numhdbuns', $this->numhdbuns);
      $stmt->bindParam(':numhamburgers', $this->numhamburgers);
      $stmt->bindParam(':numhbbuns', $this->numhbbuns);
      $stmt->bindParam(':vegetarian', $this->vegetarian);
      $stmt->bindParam(':dietaryrestriction', $this->dietaryrestriction);
      // Execute query
      if($stmt->execute()) {
        return true;
      }

      // Print error if something goes wrong
      printf("Error: %s.\n", $stmt->error);

      return false;
}
public function updatePaid() {
      // Create query
      $query = 'UPDATE ' . $this->table . 
 
      ' SET paid = :paid, paidonline = :paidonline
          WHERE id = :id';


      // Prepare statement
      $stmt = $this->conn->prepare($query);

      // Bind data
      $stmt->bindParam(':id', $this->id);

      $stmt->bindParam(':paid', $this->paid);
      $stmt->bindParam(':paidonline', $this->paidonline);


      // Execute query
      if($stmt->execute()) {
        return true;
      }

      // Print error if something goes wrong
      printf("Error: %s.\n", $stmt->error);

      return false;
}
public function updateMealEventReg() {
      // Create query
 
      $query = 'UPDATE ' . $this->table . 
      ' SET mealchoice = :mealchoice, 
            dietaryrestriction = :dietaryrestriction,
            ddattenddinner = :ddattenddinner,
            modifiedby = :modifiedby, modifieddate = NOW()
          WHERE id = :id';


      // Prepare statement
      $stmt = $this->conn->prepare($query);
    
      // Bind data
      $stmt->bindParam(':id', $this->id);

      $stmt->bindParam(':dietaryrestriction', $this->dietaryrestriction);
      $stmt->bindParam(':mealchoice', $this->mealchoice);
      $stmt->bindParam(':ddattenddinner', $this->ddattenddinner);
      $stmt->bindParam(':modifiedby', $this->modifiedby);

      // Execute query
      if($stmt->execute()) {
        return true;
      }

      // Print error if something goes wrong
      printf("Error: %s.\n", $stmt->error);

      return false;
}public function deleteUserid($userid) {
        
      // Create query
      $query = 'DELETE FROM ' . $this->table . ' WHERE userid = :userid';

      // Prepare statement
      $stmt = $this->conn->prepare($query);

      // Clean data
      $this->id = htmlspecialchars(strip_tags($this->id));

      // Bind data
      $stmt->bindParam(':userid', $userid);

      // Execute query
      if($stmt->execute()) {
        return true;
      }


      return false;
}
public function deleteEventid($eventid) {
        
  // Create query
  $query = 'DELETE FROM ' . $this->table . ' WHERE eventid = :eventid';

  // Prepare statement
  $stmt = $this->conn->prepare($query);

  // Clean data
  $this->id = htmlspecialchars(strip_tags($this->id));

  // Bind data
  $stmt->bindParam(':eventid', $eventid);

  // Execute query
  if($stmt->execute()) {
    return true;
  }

  // Print error if something goes wrong
  printf("Error: %s.\n", $stmt->error);

  return false;
}
    // Delete Danceevent
    public function delete() {
   
          // Create query
          $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';

          // Prepare statement
          $stmt = $this->conn->prepare($query);

          // Clean data
          $this->id = htmlspecialchars(strip_tags($this->id));

          // Bind data
          $stmt->bindParam(':id', $this->id);

          // Execute query
          if($stmt->execute()) {
            return true;
          }

          // Print error if something goes wrong
          printf("Error: %s.\n", $stmt->error);

          return false;
    }
    
}
?>