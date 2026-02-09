<!DOCTYPE html>
<html>
<head>
    <?php include('sidebar.php')?>
    <div class="mobile-menu-overlay"></div>

    <div class="main-container">
        <div class="pd-ltr-20 xs-pd-20-10">
            <div class="min-height-200px">
                <div class="pd-20 card-box mb-30">
                    <div class="clearfix">
                        <div class="pull-left">
                            <h4 class="text-blue h4">Shop adding Forms</h4>
                            <p class="mb-30"></p>
                        </div>
                    </div>
                    <!-- Form with 
                     validation -->
                    <form id="shopForm" action="storingShop.php" method="post" enctype="multipart/form-data">



                    <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Owner</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="shopowner" id="shopowner" class="custom-select col-12"  required>
                                    <?php 
                                    $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
                                    $query = " 
                                                SELECT * 
                                                FROM shopowner
                                                 ";
                                    $result = mysqli_query($connect, $query);
                                    ?>
                                    <option selected="" value="">Choose...</option>
                                    <?php while($row = mysqli_fetch_array($result)) { ?>
                                        <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">District</label>
                            <div class="col-sm-12 col-md-10">
                                <select name="district" id="district" class="custom-select col-12" onchange="viewplace()" required>
                                    <?php 
                                    $connect = mysqli_connect('localhost', 'root', '', 'rent_kart');
                                    $query = "SELECT * FROM `district`";
                                    $result = mysqli_query($connect, $query);
                                    ?>
                                    <option selected="" value="">Choose...</option>
                                    <?php while($row = mysqli_fetch_array($result)) { ?>
                                        <option value="<?php echo $row[0]; ?>"><?php echo $row[1]; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Place</label>
                            <div class="col-sm-12 col-md-10">
                                <select id="place-dropdown" name="place" class="custom-select col-12" required>
                                    <option value="" selected="">Choose...</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Shop Name</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="name" placeholder="Enter Shop Name" required>
                            </div>
                        </div>

						<div class="form-group row">
    <label class="col-sm-12 col-md-2 col-form-label">Phone Number</label>
    <div class="col-sm-12 col-md-10">
        <input class="form-control" type="tel" name="phonenumber" placeholder="Enter Shop Phone Number" required pattern="^\d{10}$" inputmode="numeric" title="Please enter a valid 10-digit Phone number">
    </div>
</div>


                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Address</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="text" name="address" placeholder="Enter Shop Address" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Image</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="file" name="upload" placeholder="" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Opening Time</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="time" name="Opening" placeholder="Enter opening and closing time" required>
                               
                            </div>
                            
                        </div>
                        <div class="form-group row">
                            <label class="col-sm-12 col-md-2 col-form-label">Closing Time</label>
                            <div class="col-sm-12 col-md-10">
                                <input class="form-control" type="time" name="Closing" placeholder="Enter opening and closing time" required>
                               
                            </div>
                            
                        </div>

                        <div class="form-group row text-center">
                            <div class="col-sm-12 col-md-10 offset-md-1">
                                <input class="form-control btn btn-primary" type="submit" value="Submit">
                            </div>
                        </div>
                    </form>
                    <div class="collapse collapse-box" id="basic-form1">
                        <div class="code-box">
                            <div class="clearfix">
                                <a href="javascript:;" class="btn btn-primary btn-sm code-copy pull-left" data-clipboard-target="#copy-pre"><i class="fa fa-clipboard"></i> Copy Code</a>
                                <a href="#basic-form1" class="btn btn-primary btn-sm pull-right" rel="content-y" data-toggle="collapse" role="button"><i class="fa fa-eye-slash"></i> Hide Code</a>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Input Validation End -->
            </div>
        </div>
    </div>

    <script>
        // Prevent form submission if validation fails
        document.getElementById('shopForm').addEventListener('submit', function(event) {
            var placeDropdown = document.getElementById('place-dropdown');
            var selectedPlace = placeDropdown.value;

            if (selectedPlace == "") {
                event.preventDefault(); // Prevent form submission
                alert("Please select a place.");
            }
        });

        // AJAX to populate place dropdown based on district selection
        function viewplace() {
            var districtId = document.getElementById('district').value;
            if (districtId) {
                var xhr = new XMLHttpRequest();
                xhr.open('GET', 'get_places.php?district_id=' + districtId, true);
                xhr.onreadystatechange = function() {
                    if (xhr.readyState == 4 && xhr.status == 200) {
                        var response = JSON.parse(xhr.responseText);
                        var placeDropdown = document.getElementById('place-dropdown');
                        placeDropdown.innerHTML = '<option value="" selected="">Choose...</option>'; 

                        if (response.length > 0) {
                            response.forEach(function(place) {
                                var option = document.createElement('option');
                                option.value = place.placeid;
                                option.textContent = place.PlaceName;
                                placeDropdown.appendChild(option);
                            });
                        } else {
                            placeDropdown.innerHTML += '<option>No places available</option>';
                        }
                    }
                };
                xhr.send();
            }
        }
    </script>

    <!-- js -->
    <script src="../vendors/scripts/core.js"></script>
    <script src="../vendors/scripts/script.min.js"></script>
    <script src="../vendors/scripts/process.js"></script>
    <script src="../vendors/scripts/layout-settings.js"></script>
</body>
</html>
