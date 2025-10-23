<?php 
 include_once("templates/header.php");

 /* Verifica se tem uma variável 'id' na URL */

 if (isset($_GET['id'])) {

  $postId = $_GET['id'];
  $currentPost;
 # Verifica se o id do post que veio da URL é o mesmo id do post do backend
  foreach($posts as $post) {
   if($post['id'] == $postId) {
    $currentPost = $post;
   }
  }
 }

?>
 
<main id="post-container">
 <div class="content-container">
  <h1 id="main-title">
   <?= $currentPost['title'] ?>
  </h1>
  <p id="post-description">
   <?= $currentPost['description'] ?>
  </p>
  <div class="img-container">
   <img 
    src="<?= $BASE_URL ?>/img/<?= $currentPost['img'] ?>" 
    alt="<?= $currentPost['title']?> ">
  </div>
  <p class="post-content">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis eligendi ad sint veritatis? Fuga eius nulla error, veritatis nemo in accusantium officiis asperiores atque ipsum, incidunt vero facere id sequi?
  Maiores temporibus nisi amet inventore optio dolore placeat error recusandae minus quo corrupti quos voluptatum eligendi consequuntur quasi laboriosam autem, saepe adipisci dolorum incidunt qui sapiente id? Voluptate, repudiandae assumenda?
  Distinctio suscipit dignissimos quam est accusantium eius, earum ea ab soluta rerum nihil impedit incidunt nisi, corrupti laboriosam commodi iusto nam doloribus nobis labore sint quia iste. Officiis, expedita mollitia!
  Quae obcaecati sunt ratione amet? Mollitia sapiente, ad neque magni veritatis eius eos eveniet quasi voluptatem debitis quo sed est aliquid vero necessitatibus, aspernatur corporis maxime aperiam! Ipsum, quibusdam voluptates.
  Sunt quasi iste quae, hic tenetur neque commodi mollitia dolore? Ea pariatur ut quos ab corrupti hic, nostrum natus ex porro facere voluptatem. Hic facere adipisci accusantium. At, consequatur similique? Lorem ipsum dolor sit amet, consectetur adipisicing elit. Perspiciatis eligendi ad sint veritatis? Fuga eius nulla error, veritatis nemo in accusantium officiis asperiores atque ipsum, incidunt vero facere id sequi?
  Maiores temporibus nisi amet inventore optio dolore placeat error recusandae minus quo corrupti quos voluptatum eligendi consequuntur quasi laboriosam autem, saepe adipisci dolorum incidunt qui sapiente id? Voluptate, repudiandae assumenda?
  Distinctio suscipit dignissimos quam est accusantium eius, earum ea ab soluta rerum nihil impedit incidunt nisi, corrupti laboriosam commodi iusto nam doloribus nobis labore sint quia iste. Officiis, expedita mollitia!
  Quae obcaecati sunt ratione amet? Mollitia sapiente, ad neque magni veritatis eius eos eveniet quasi voluptatem debitis quo sed est aliquid vero necessitatibus, aspernatur corporis maxime aperiam! Ipsum, quibusdam voluptates.
  Sunt quasi iste quae, hic tenetur neque commodi mollitia dolore? Ea pariatur ut quos ab corrupti hic, nostrum natus ex porro facere voluptatem. Hic facere adipisci accusantium. At, consequatur similique?</p>
 </div>
 <aside id="nav-container">
 <h3 id="tags-title">Tags</h3>
 <ul id="tag-list">
  <?php foreach($currentPost['tags'] as $tag): ?>
    <li>
      <a href="#">
       <?= $tag ?>
      </a>
    </li>
   <?php endforeach; ?>
 </ul>

 <h3 id="categories-title">Categorias</h3>
  <ul id="categories-list">
   <?php foreach($categories as $category): ?>
    <li>
      <a href="#">
       <?= $category ?>
      </a>
    </li>
   <?php endforeach; ?>
  </ul>
 
</aside>
</main>



<?php 
 include_once("templates/footer.php");
?>