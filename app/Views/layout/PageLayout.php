<!DOCTYPE html> 
<html lang="en"> 
 
<head> 
 <meta charset="UTF-8"> 
 <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
 <title>Protal Berita Codeigniter</title> 
 
 <!-- Bootstrap CSS --> 
 <!-- <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />  -->
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head> 
 
<body> 
 
 <nav class="navbar navbar-expand-lg navbar-dark bg-primary"> 
  <div class="container"> 
   <a class="navbar-brand" href="<?= base_url() ?>">Home</a> 
   <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria
   label="Toggle navigation"> 
    <span class="navbar-toggler-icon"></span> 
   </button> 
   <div class="collapse navbar-collapse" id="navbarNav"> 
    <ul class="navbar-nav"> 
     <li class="nav-item"> 
      <a class="nav-link" href="<?= base_url('about') ?>">About</a> 
     </li> 
     <li class="nav-item"> 
      <a class="nav-link" href="<?= base_url('contact') ?>">Contact</a> 
     </li> 
     <li class="nav-item"> 
      <a class="nav-link" href="<?= base_url('faqs') ?>">Faqs</a> 
     </li> 
    </ul> 
   </div> 
  </div> 
 </nav> 
 
 
 <header class="jumbotron jumbotron-fluid"> 
  <div class="container"> 
   <div class="row"> 
    <div class="col-md-12"> 
     <h1 class="h1">Portal Berita Codeigniter</h1> 
    </div> 
   </div> 
  </div> 
    </header> 
     
    <?= $this->renderSection('content') ?> 
 
 <footer class="jumbotron jumbotron-fluid mt-5 mb-0"> 
  <div class="container text-center">Copyright &copy <?= Date('Y') ?> CI  News</div> 
 </footer> 
 
 <!-- Jquery dan Bootsrap JS --> 
 <!-- <script src="<?= base_url('js/jquery.min.js') ?>"></script> 
 <script src="<?= base_url('js/bootstrap.min.js') ?>"></script>  -->
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
 
</body> 
 
</html> 