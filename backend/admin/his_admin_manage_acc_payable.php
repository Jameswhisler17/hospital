<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['ad_id'];
  if(isset($_GET['delete_account']))
  {
        $id=intval($_GET['delete_account']);
        $adn="delete from his_accounts where acc_number=?";
        $stmt= $mysqli->prepare($adn);
        $stmt->bind_param('i',$id);
        $stmt->execute();
        $stmt->close();	 
  
          if($stmt)
          {
            $success = "Payable Account Records Deleted";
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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Comptabilité</a></li>
                                <li class="breadcrumb-item active">Gérer les comptes fournisseurs</li>
                            </ol>
                        </div>
                        <h4 class="page-title">Gérer les comptes fournisseurs</h4>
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
                                <div class="col-12 text-sm-center form-inline">
                                    <div class="form-group mr-2" style="display:none">
                                        <select id="demo-foo-filter-status" class="custom-select custom-select-sm">
                                            <option value="">Afficher tout</option>
                                            <option value="Discharged">Sortis</option>
                                            <option value="OutPatients">Patients externes</option>
                                            <option value="InPatients">Patients hospitalisés</option>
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
                                    <th data-toggle="true">Nom du compte</th>
                                    <th data-hide="phone">Numéro du compte</th>
                                    <th data-hide="phone">Montant</th>
                                    <th data-hide="phone">Action</th>
                                </tr>
                                </thead>
                                <?php
                                    $ret = "SELECT * FROM  his_accounts WHERE acc_type = 'Payable Account' ORDER BY RAND()"; 
                                    $stmt = $mysqli->prepare($ret);
                                    $stmt->execute();
                                    $res = $stmt->get_result();
                                    $cnt = 1;
                                    while ($row = $res->fetch_object()) {
                                ?>
                                <tbody>
                                <tr>
                                    <td><?php echo $cnt; ?></td>
                                    <td><?php echo $row->acc_name; ?></td>
                                    <td><?php echo $row->acc_number; ?></td>
                                    <td>$ <?php echo $row->acc_amount; ?></td>
                                    <td>
                                        <a href="his_admin_view_single_payable_account.php?acc_number=<?php echo $row->acc_number; ?>" class="badge badge-success"><i class="fas fa-eye"></i> Voir</a>
                                        <a href="his_admin_update_single_payable_account.php?acc_number=<?php echo $row->acc_number; ?>" class="badge badge-warning"><i class="fas fa-clipboard-check"></i> Modifier</a>
                                        <a href="his_admin_manage_acc_payable.php?delete_account=<?php echo $row->acc_number; ?>" class="badge badge-danger"><i class="fas fa-trash-alt"></i> Supprimer</a>
                                    </td>
                                </tr>
                                </tbody>
                                <?php $cnt++; } ?>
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
                    </div> <!-- fin .card-box -->
                </div> <!-- fin col -->
            </div>
            <!-- fin ligne -->

        </div> <!-- fin container -->

    </div> <!-- fin contenu -->

    <!-- Début du pied de page -->
    <?php include('assets/inc/footer.php'); ?>
    <!-- Fin du pied de page -->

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