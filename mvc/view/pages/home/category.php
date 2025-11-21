<!-- /product categories /content-6-section -->
<section class="w3l-grids-hny-2">
	<div class="grids-hny-2-mian py-5">
		<div class="container py-lg-5">
				
			<h3 class="hny-title mb-0 text-center">Shop With <span>Us</span></h3>
			<p class="mb-4 text-center">Handpicked Favourites just for you</p>
			<div class="welcome-grids row mt-5">
			  <?php foreach ($categories as $item) : ?>
				<div class="col-lg-2 col-md-4 col-6 welcome-image">
					<div class="boxhny13">
							<a href="#URL">
								<img src="./mvc/view/assets/images/<?= $item['img']?>" class="img-fluid" alt="" />
							<div class="boxhny-content">
								<h3 class="title">Product</h3>
							</div>
						</a>
					</div>
					<h4><a href="#URL"><?= $item['catname']?></a></h4>

				</div>
			  <?php endforeach; ?>
			</div>

		</div>
	</div>
</section>
<!-- //product categories -->

