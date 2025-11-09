<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['ad_id'];
  if(isset($_GET['deleteRequest']))
  {
        $id=intval($_GET['deleteRequest']);
        $adn="DELETE FROM his_pwdresets WHERE  id = ?";
        $stmt= $mysqli->prepare($adn);
        $stmt->bind_param('i',$id);
        $stmt->execute();
        $stmt->close();	 
  
          if($stmt)
          {
            $success = "Deleted";
          }
            else
            {
                $err = "Try Again Later";
            }
    }
?>

<!DOCTYPE html>
<html lang="en">
    
<?php include('assets/inc/head.php');?>

    <body>

        <!-- Begin page -->
        <div id="wrapper">

            <!-- Topbar Start -->
                <?php include('assets/inc/nav.php');?>
            <!-- end Topbar -->

            <!-- ========== Left Sidebar Start ========== -->
                <?php include("assets/inc/sidebar.php");?>
            <!-- Left Sidebar End -->

            <!-- ============================================================== -->
            <!-- Start Page Content here -->
            <!-- ============================================================== -->

            <div class="content-page">
    <div class="content">

        <!-- Début du contenu -->
        <div class="container-fluid">
            
            <!-- Début du titre de la page -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box">
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Tableau de bord</a></li>
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Réinitialisations de mot de passe</a></li>
                                <li class="breadcrumb-item active">Gérer</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Comptes demandant une réinitialisation de mot de passe</h4>
                    </div>
                </div>
            </div>     
            <!-- Fin du titre de la page --> 

            <div class="row">
                <div class="col-12">
                    <div class="card-box">
                        <h4 class="header-title"></h4>
                        <div class="mb-2">
                            <div class="row">
                                <div class="col-12 text-sm-center form-inline" >
                                    <div class="form-group mr-2" style="display:none">
                                        <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                            <option value="">Afficher tout</option>
                                            <option value="Discharged">Sortis</option>
                                            <option value="OutPatients">Patients externes</option>
                                            <option value="InPatients">Patients internes</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <input id="demo-foo-search" type="text" placeholder="Rechercher" class="form-control form-control-sm" autocomplete="on">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="table-responsive">
                            <table id="demo-foo-filtering" class="table table-bordered toggle-circle mb-0" data-page-size="7">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th data-toggle="true">Email</th>
                                    <th data-hide="phone">Token de réinitialisation de mot de passe</th>
                                    <th data-hide="phone">Date de demande</th>
                                    <th data-hide="phone">Action</th>
                                </tr>
                                </thead>
                                <?php
                                    
                                    $ret="SELECT * FROM  his_pwdresets"; 
                                    $stmt= $mysqli->prepare($ret) ;
                                    $stmt->execute() ;//ok
                                    $res=$stmt->get_result();
                                    $cnt=1;
                                    while($row=$res->fetch_object())
                                    {
                                        //formatage de l'heure au format DD-MM-YYYY
                                        $requestedtime = $row->created_at;

                                        if($row->status == 'Pending')
                                        {
                                            $action = "<td><a href='his_admin_update_doc_password.php?email=$row->email&pwd=$row->pwd' class='badge badge-danger'><i class='fas fa-edit'></i>Réinitialiser le mot de passe</a></td>";
                                        }
                                        else
                                        {
                                            $action = "<td><a href='mailto:$row->email?subject=Demande de réinitialisation de mot de passe&body=Token:$row->token,   Nouveau mot de passe=$row->pwd' class='badge badge-success'><i class='fas fa-envelope'></i>Envoyer un mail</a></td>";
                                        }
                                ?>

                                    <tbody>
                                    <tr>
                                        <td><?php echo $cnt;?></td>
                                        <td><?php echo $row->email;?></td>
                                        <td><?php echo $row->token;?></td>
                                        <td><?php echo date('d-M-Y h:m', strtotime($requestedtime));?></td>
                                        <?php echo $action;?>
                                    </tr>
                                    </tbody>
                                <?php  $cnt = $cnt +1 ; }?>
                                <tfoot>
                                <tr class="active">
                                    <td colspan="8">
                                        <div class="text-right">
                                            <ul class="pagination pagination-rounded justify-content-end footable-pagination m-t-10 mb-0"></ul>
                                        </div>
                                    </td>
                                </tr>
                                </tfoot>
                            </table>
                        </div> <!-- fin .table-responsive-->
                    </div> <!-- fin card-box -->
                </div> <!-- fin col -->
            </div>
            <!-- fin row -->

        </div> <!-- container -->

    </div> <!-- content -->

    <!-- Début du pied de page -->
     <?php include('assets/inc/footer.php');?>
    <!-- fin Pied de page -->

</div>

            <!-- ============================================================== -->
            <!-- End Page content -->
            <!-- ============================================================== -->


        </div>
        <!-- END wrapper -->


        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- Vendor js -->
        <script src="assets/js/vendor.min.js"></script>

        <!-- Footable js -->
        <script src="assets/libs/footable/footable.all.min.js"></script>

        <!-- Init js -->
        <script src="assets/js/pages/foo-tables.init.js"></script>

        <!-- App js -->
        <script src="assets/js/app.min.js"></script>
        
    </body>

</html>