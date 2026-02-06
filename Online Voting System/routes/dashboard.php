<?php session_start();
if(!isset($_SESSION['userdata'])){
    header("location: ../");
}

$userdata = $_SESSION['userdata'];
$groupsdata = $_SESSION['groupsdata'];
if($_SESSION['userdata']['status']==0){
    $status='<b style="color:red">Not Voted</b>';
}
else{
    $status='<b style="color:green"> Voted</b>';
}
?>

<html>
    <head>
        <title>Online Voting System - Dashboard</title>
        <link rel="stylesheet" href="../css/stylesheet.css">
    </head>
    <body>
        <style>
            h1{
                background-color: skyblue;
                border-radius: 25px;
                padding: 10px;
                margin: 0;
            }
            
            /* --- Hamburger Menu Styles --- */
            .menu-container {
                float: left;
                margin: 25px;
            }

            #menuToggle {
                display: block;
                position: relative;
                z-index: 10;
                user-select: none;
            }

            #menuToggle input {
                display: block;
                width: 40px;
                height: 32px;
                position: absolute;
                top: -7px;
                left: -5px;
                cursor: pointer;
                opacity: 0; 
                z-index: 11; 
            }

            #menuToggle span {
                display: block;
                width: 33px;
                height: 4px;
                margin-bottom: 5px;
                position: relative;
                background: #3498db;
                border-radius: 3px;
                z-index: 10;
                transition: transform 0.5s cubic-bezier(0.77,0.2,0.05,1.0),
                            background 0.5s cubic-bezier(0.77,0.2,0.05,1.0),
                            opacity 0.55s ease;
            }

            #menu {
                position: absolute;
                width: 180px;
                margin: -100px 0 0 -50px;
                padding: 125px 50px 50px 50px;
                background: #ededed;
                list-style-type: none;
                border-radius: 0 0 10px 0;
                box-shadow: 0 0 10px rgba(0,0,0,0.2);
                transform-origin: 0% 0%;
                transform: translate(-100%, 0);
                transition: transform 0.5s cubic-bezier(0.77,0.2,0.05,1.0);
            }

            #menu li { padding: 10px 0; font-size: 18px; text-align: left;}
            #menu li a { text-decoration: none; color: #232323; font-family: sans-serif; }
            #menu li a:hover { color: #3498db; }

            #menuToggle input:checked ~ ul { transform: none; }
            #menuToggle input:checked ~ span:nth-last-child(3) { transform: rotate(45deg) translate(2px, -1px); }
            #menuToggle input:checked ~ span:nth-last-child(2) { opacity: 0; transform: rotate(0deg) scale(0.2, 0.2); }
            #menuToggle input:checked ~ span:nth-last-child(1) { transform: rotate(-45deg) translate(0, -1px); }
            /* ---------------------------- */

            #Profile{
                background-color: white;
                width: 20%;
                padding: 20px;
                float: left;
            }

            #Group{
                background-color: white;
                width: 60%;
                padding: 20px;
                float: right;
            }

            .votebtn{
                padding: 5px;
                font-size: 15px;
                background-color: #3498db;
                color: white;
                border-radius: 5px;
                cursor: pointer;
            }

            #mainPanal{
                padding: 10px;
            }
        </style>

        <div id="mainSection">
            <center>
                <div id="headerSection">
                    <div class="menu-container">
                        <div id="menuToggle">
                            <input type="checkbox" />
                            <span></span>
                            <span></span>
                            <span></span>
                            <ul id="menu">
                                <li><a href="dashboard.php">Home</a></li>
                                <?php if(intval($_SESSION['userdata']['role']) === 3) { ?>
                                    <li><a href="admin_dashboard.php">Admin Panel</a></li>
                                <?php } ?>
                                <li><a href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                    <h1>Online Voting System</h1>
                </div>
            </center>
            <hr>

            <div id="mainPanal">
                <div id="Profile">
                    <center><img src="/Online Voting System/api/upload/<?php echo $userdata['photo']?>" height="100" width="100"><br><br></center>
                    <b>Name:</b> <?php echo $userdata['name']; ?><br><br>
                    <b>Mobile:</b> <?php echo $userdata['mobile']; ?><br><br>
                    <b>Address:</b> <?php echo $userdata['address'] ?? 'N/A'; ?><br><br>
                    <b>Status:</b> <?php echo $status ?><br><br>
                </div>

                <div id="Group">
                    <?php
                    if (!empty($_SESSION['groupsdata'])) {
                        $groupsdata = $_SESSION['groupsdata'];
                        for ($i = 0; $i < count($groupsdata); $i++) {
                    ?>
                            <div>
                                <img style="float: right;" src="/Online Voting System/api/upload/<?php echo $groupsdata[$i]['photo'] ?>" height="100" width="100">
                                <b>Group Name:</b> <?php echo $groupsdata[$i]["name"] ?><br><br>
                                <b>Votes:</b> <?php echo $groupsdata[$i]["votes"] ?><br><br>
                                
                                <form action="../api/vote.php" method="POST">
                                    <input type="hidden" name="gvotes" value="<?php echo $groupsdata[$i]['votes'] ?>">
                                    <input type="hidden" name="gid" value="<?php echo $groupsdata[$i]['id'] ?>">
                                    
                                    <?php 
                                    if($userdata['status'] == 0){
                                        ?>
                                        <input type="submit" name="votebtn" value="Vote" class="votebtn">
                                        <?php
                                    } else {
                                        ?>
                                        <button disabled type="button" class="votebtn" style="background-color: green;">Voted</button>
                                        <?php
                                    }
                                    ?>
                                </form>
                            </div>
                            <hr>
                    <?php
                        }
                    } else {
                        echo "<div style='padding:10px;'><b>No groups found.</b></div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </body>
</html>