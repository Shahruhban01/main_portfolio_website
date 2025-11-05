<html lang="en"><head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title> Enrollement GDC Baramulla </title>
    <link rel="icon" href="/db/img/favicon.ico" type="image/x-icon">
    
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="dbjs9.js?version=1750083190" cache-control:="" no-cache,="" must-revalidate=""></script>   
   <style>
   body {
  padding-top: 20px;
  padding-bottom: 20px;
}

.navbar {
  margin-bottom: 20px;
}
   </style>
    
</head>  
<body>
 <div class="container">

      <!-- Static navbar -->
      <nav class="navbar navbar-inverse">
        <div class="container-fluid">
          <div class="navbar-header">
            <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
              <span class="sr-only">Toggle navigation</span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
              <span class="icon-bar"></span>
            </button>
            <a class="navbar-brand" href="#" style=" font-size: 22px;  color:#fafafa"> GDC Baramulla</a>
            
          </div>
          <div id="navbar" class="navbar-collapse collapse">
            <ul class="nav navbar-nav">
              <li><a href="#" id="dbhomelink">Home</a></li>
              <li><a href="#" id="aboutus"> About Us</a></li>
              <li><a href="#" id="contact">Contact</a> </li>
              
              
              <li class="dropdown">
            
                                <a href="" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Course Selection <span class="caret"></span></a>
                                <ul class="dropdown-menu"> <li> <a href="db/getstudentdetails.php"> View Opted Subjects</a>  </li></ul></li><li class="dropdown">
                                      <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Time Table <span class="caret"></span></a>
                                      <ul class="dropdown-menu"> 
                                      <li><a href="db/getstudentdetails.php" id="rollno">  Know your Roll No </a></li>	
                                      <li role="separator" class="divider"></li>    
                                      <li><a href="http://admissions.baramullacollege.net/doc/tt/TT-135.pdf" id="tt"> Know Your Time Table </a></li>
                                      </ul>
                                      </li><li class="dropdown">
                                      <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Results <span class="caret"></span></a>
                                      <ul class="dropdown-menu"> 

                                  <li> <a href="getResult3rd_2023.php" id="rollno"> Know your 3rd Semester  Result Batch 2023</a> </li> 
                                  <li> <a href="getResult2nd_2023.php" id="rollno"> Know your 2nd Semester  Result Batch 2023</a> </li> 
                                      
                                  <li> <a href="getResult1stsem2023.php" id="rollno"> Know your 1st Semester  Result Batch 2023</a> </li> 
                              
                              
                             
                              
                              
                              </ul> 
            
            </li></ul>
            <ul class="nav navbar-nav navbar-right">
                      
              <li class="dropdown">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">Logoff <span class="caret"></span></a>
          <ul class="dropdown-menu">
            <li><a href="logout-action.php">Logoff</a></li>
            <li role="separator" class="divider"></li>
             <li><a href="resetpassword.php">Change Password</a></li>

           <li>  <a href="getResult3rdsem2023_int.php" id="rollno">  </a></li>
        <!--   <li>  <a href="getResult3rd_2023.php" id= "rollno">  </a></li>  -->
          </ul>
        </li>
              
            
            </ul>
          </div><!--/.nav-collapse -->
        </div><!--/.container-fluid -->
      </nav>

      <!-- Main component for a primary marketing message or call to action -->
      
         <div id="dbhomemenu">
       		    <div class="jumbotron">
  			        	<h1>Welcome!</h1>
                 
                <!--  <p class="btn btn-success btn-md"><b>Admit Card(Roll No Slip) shall be available for download soon...<b></a>  </p> -->
						 <p class="btn btn-success btn-md"> Form Received and Fee Paid  </p><br> <br><p class="btn btn-success btn-md"><img src="https://admissions.baramullacollege.net/img/animated-new.gif"><a style="color:white; text-decoration:none;" href="/ems2025/">Apply for  4th Semester Examination, Batch 2023</a> </p>		        	</div>
          </div>
      
     
          <div id="dbbody" style="display: none;">
                  <div class="jumbotron" style="padding:0px;">
                         <div class="panel panel-primary">
                             <!-- Default panel contents -->
                              <div class="panel-heading"> <strong id="pan_title">   </strong></div>
                                  <div class="panel-body">
                                       <div class="row">

                                           <div class="col-sm-2">
                                                 <label for="formno">Form No</label>
                                                  <input required="" class="form-control" placeholder="Student Form No" id="formno" name="formno" type="text">
                                              </div>  
   
                                             <div class="col-sm-1"> 
                                             <div id="button_view">
                                             <label for="view">View</label><button type="button" class="btn btn-primary" id="btnview">  <span class="glyphicon glyphicon-search"></span></button>
                                         </div>
             
                                   </div>
  
 
                              </div>

                          </div>
  
                          <div id="loading" style="display: none;">
                                 <p>
                                        <button type="button" class="btn btn-default btn-lg">
                                        <span class="glyphicon glyphicon-hourglass"></span> Loading Student Details ...
                                        </button>
                                    </p>
  
  
                          </div>
 
                          <!-- Default panel contents -->
                         <div id="tblsroll">
                                    <div class="table-responsive">
  
                                           <table class="table table-striped">
              
                                                 <tbody id="tblbody">
               
                                                   </tbody>
                                           </table>
                                     <div id="msgfooter">
                                      </div> 

  
                          </div>

                  </div>
  
            </div>
       
          </div>
        </div>
      
          <div id="dbbody2" style="display: none;">
       		    <div class="jumbotron" style="padding:0px;">
               <div class="panel panel-primary">

                           <div class="panel-heading"> <strong id="pan_title2">  Registration Count </strong></div>
                                  <div class="panel-body">
                                       <div class="row">
                                       <div class="table-responsive">
  
                                           <table class="table table-striped">
  <thead class="thead-dark">
    <tr>
      <th scope="col">Forms</th>
      <th scope="col">Boys</th>
      <th scope="col">Girls</th>
      <th scope="col">Total</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>Submitted(Online)</td>
      <td id="sonmales"></td>
      <td id="sonfemales"></td>
      <td id="sontotal"></td>
    </tr>
    <tr>
    <td> Fee Paid</td>
    <td id="feepaidmalecount"></td>
      <td id="feepaidfemalecount"></td>
      <td id="feepaidtotalcount"></td>
    </tr>
    
  </tbody>
</table>

</div>
                                       
                                      </div>
                                 
                  </div>


               </div>
		        	</div>
          </div>
      
       
       <hr>
       <hr>
        <footer>
            <p style="text-align:center;">© 2015-25 - PG Department of Computer Science, Government College Baramulla</p>
        </footer>
    </div>
 
    
    <!-- /container -->
   
    

                                		                                		                            <span id="PING_IFRAME_FORM_DETECTION" style="display: none;"></span></body></html>