<?php 

if(!class_exists('element_gva_images_box')):
	class element_gva_images_box{
		public function render_form(){
			return array(
			  'type'          => 'gva_images_box',
				'title'        => t('Images Box'),
				'fields' => array(
					array(
						'id'        => 'title',
						'type'      => 'text',
						'title'     => t('Title'),
						'admin'     => true
					),
					array(
	                  'id'           => "content",
	                  'type'         => 'text',
	                  'title'        => t("Content"),
	               ),
					array(
						'id'        => 'image',
						'type'      => 'upload',
						'title'     => t('Images'),
						'class'		=> 'width-1-2'
					),
					array(
						'id'        => 'link',
						'type'      => 'text',
						'title'     => t('Link Image'),
						'class'		=> 'width-1-2'
					),

					array(
						'id'        => 'target',
						'type'      => 'select',
						'title'     => t('Open in new window'),
						'desc'      => t('Adds a target="_blank" attribute to the link'),
						'options'   => array( 'off' => 'No', 'on' => 'Yes' ),
						'std'       => 'on',
						'class'		=> 'width-1-3'
					),

					array(
						'id'        => 'el_class',
						'type'      => 'text',
						'title'     => t('Extra class name'),
						'desc'      => t('eg: class'),
						'class'		=> 'width-1-3'
					),
					array(
	                  'id'        => 'style',
	                  'type'      => 'select',
	                  'title'     => t('Style'),
	                  'desc'      => t('eg: Style 01'),
	                  'options'   => array(
	                     'style-1'   => 'Style 01',
	                     'style-2'   => 'Style 02',
	                  ),
	                  'class'     => 'width-1-3'
	               ),
					array(
						'id'        => 'animate',
						'type'      => 'select',
						'title'     => t('Animation'),
						'desc'      => t('Entrance animation for element'),
						'options'   => gavias_content_builder_animate(),
						'class'     => 'width-1-2'
					), 
					array(
						'id'        => 'animate_delay',
						'type'      => 'select',
						'title'     => t('Animation Delay'),
						'options'   => gavias_content_builder_delay_wow(),
						'desc'      => '0 = default',
						'class'     => 'width-1-2'
					), 
			
				),                                     
			);
		}

		public static function render_content( $attr = array(), $content = '' ){
			global $base_url;
			extract(gavias_merge_atts(array(
				'title'              => '',
				'content'            => '',
				'icon'               => '',
				'image'              => '',
				'link'               => '',
				'target'             => '',
				'style'              => 'style-v1',
				'el_class'           => '',
				'animate'            => '',
				'animate_delay'      => ''
			), $attr));

			// target
			if( $target =='on' ){
				$target = ' target="_blank"';
			} else {
				$target = false;
			}

			if($image) $image = $base_url . $image;  

			if($style) $el_class .= ' ' . $style;
			if($animate) $el_class .= ' wow ' . $animate; 

			$link = gavias_get_uri($link);
			ob_start();
			?>

		  	
			<?php if($style == 'style-1'){ ?>
				<div class="images-box-one__single <?php print $el_class; ?>">
					<?php
	                  if($link){ 
	                     print '<a class="images-box-one__link" href="' . $link . '"></a>';
	                  } 
	               	?>
				  	<?php 
				  		if($image){
						 	print '<div class="images-box-one__image">';
							  		print '<img src="' . $image .'" alt="' . $title . '" />';
						 	print '</div>';  
					  	} 
				  		if($title){ 
				  			print '<h3 class="images-box-one__title">'; 
								print $title;
							print '</h3>';
				   		} 
				   		if($content){ 
				  			print '<div class="images-box-one__desc">'; 
								print $content;
							print '</div>';
				   		}
				   	?> 
				</div>
			<?php } ?>  
			<?php if($style == 'style-2'){ ?>
				<div class="images-box-two__single <?php print $el_class; ?>">
					<?php
	                  if($link){ 
	                     print '<a class="images-box-two__link" href="' . $link . '"></a>';
	                  } 
	               	?>
				  	<?php 
				  		if($image){
						 	print '<div class="images-box-two__image">';
							  		print '<img src="' . $image .'" alt="' . $title . '" />';
						 	print '</div>';  
					  	} 
				  		if($title){ 
				  			print '<h3 class="images-box-two__title">'; 
								print $title;
							print '</h3>';
				   		}
				   		if($content){ 
				  			print '<div class="images-box-two__desc">'; 
								print $content;
							print '</div>';
				   		} 
				   	?> 
				</div>
			<?php } ?> 


			<?php return preg_replace('/ +/'," ", ob_get_clean()) ?>
		  <?php            
		} 

	}
endif;   
