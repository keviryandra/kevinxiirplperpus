<div class="dashboard-wrapper"> <!-- pembungkus utama dashboard -->
    
    <div class="container-fluid dashboard-content"> <!-- container bootstrap full lebar untuk isi dashboard -->

        <?php
        // mengecek apakah variabel $page ada atau tidak
        if (isset($page)) { 

            // jika ada, maka load / tampilkan file view sesuai isi variabel $page
            $this->load->view($page); 

        }
        ?>

    </div> <!-- penutup container isi dashboard -->

</div> <!-- penutup pembungkus dashboard -->