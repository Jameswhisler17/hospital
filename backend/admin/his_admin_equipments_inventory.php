<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['ad_id'];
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
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Inventaire</a></li>
                                <li class="breadcrumb-item active">Équipements | Inventaire des biens</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>     
            <!-- Fin du titre de la page --> 


            <div class="row">
                <div class="col-12">
                    <div class="card-box">
                        <h4 class="header-title">Inventaire des équipements | biens</h4>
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
                                    <th data-toggle="true">Nom de l’équipement</th>
                                    <th data-hide="phone">Code de l’équipement</th>
                                    <th data-hide="phone">Fournisseur</th>
                                    <th data-hide="phone">Département</th>
                                    <th data-hide="phone">Quantité</th>
                                    <th data-hide="phone">Action</th>
                                </tr>
                                </thead>
                                <?php
                                    /*
                                        * Récupération des détails de tous les équipements
                                    */
                                    $ret="SELECT * FROM  his_equipments ORDER BY RAND()"; 
                                    $stmt= $mysqli->prepare($ret);
                                    $stmt->execute();
                                    $res=$stmt->get_result();
                                    $cnt=1;
                                    while($row=$res->fetch_object()) {
                                ?>
                                <tbody>
                                <tr>
                                    <td><?php echo $cnt;?></td>
                                    <td><?php echo $row->eqp_name;?></td>
                                    <td><?php echo $row->eqp_code;?></td>
                                    <td><?php echo $row->eqp_vendor;?></td>
                                    <td><?php echo $row->eqp_dept;?></td>
                                    <td><?php echo $row->eqp_qty;?></td>
                                    <td>
                                        <a href="his_admin_view_single_eqp.php?eqp_code=<?php echo $row->eqp_code;?>" class="badge badge-success">
                                            <i class="far fa-eye"></i> Voir
                                        </a>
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
                        </div> <!-- fin de .table-responsive -->
                    </div> <!-- fin de card-box -->
                </div> <!-- fin de col -->
            </div>
            <!-- fin de la rangée -->

        </div> <!-- fin du container -->

    </div> <!-- fin du contenu -->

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