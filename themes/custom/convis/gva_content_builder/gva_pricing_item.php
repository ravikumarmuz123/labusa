<?php
if(!class_exists('element_gva_pricing_item')):
   class element_gva_pricing_item{
      public function render_form(){
         $fields = array(
            'type' => 'gsc_pricing_item',
            'title' => ('Pricing Item'), 
            'fields' => array(
               array(
                  'id'        => 'title',
                  'type'      => 'text',
                  'title'     => t('Title'),
                  'desc'      => t('Pricing item title'),
                  'admin'     => true
               ),
               array(
                  'id'        => 'content',
                  'type'      => 'textarea',
                  'title'     => t('Content'),
                  'desc'      => t('HTML tags allowed.'),
                  'std'       => '<ul><li><strong>List</strong> item</li></ul>',
               ),
               array(
                  'id'        => 'price',
                  'type'      => 'text',
                  'title'     => t('Price'),
                  'class'     => 'width-1-3'
               ),
               
               array(
                  'id'        => 'currency',
                  'type'      => 'text',
                  'title'     => t('Currency'),
                  'class'     => 'width-1-3'
               ),
                  
               array(
                  'id'        => 'period',
                  'type'      => 'text',
                  'title'     => t('Period'),
                  'class'     => 'width-1-3'
               ),
               
               array(
                  'id'        => 'link_title',
                  'type'      => 'text',
                  'title'     => t('Link title'),
                  'desc'      => t('Link will appear only if this field will be filled.'),
                  'class'     => 'width-1-2'
               ),
               
               array(
                  'id'        => 'link',
                  'type'      => 'text',
                  'title'     => t('Link'),
                  'desc'      => t('Link will appear only if this field will be filled.'),
                  'class'     => 'width-1-2'
               ),

               array(
                  'id'        => 'featured',
                  'type'      => 'select',
                  'title'     => t('Featured'),
                  'options'   => array( 'off' => 'No', 'on' => 'Yes' ),
                  'class'     => 'width-1-3'
               ),
               array(
                  'id'            => 'style',
                  'type'          => 'select',
                  'options'       => array(
                     'style-1'               => 'Style 01', 
                     'style-2'               => 'Style 02',
                  ),
                  'title'  => t('Style'),
                  'class'     => 'width-1-3'
               ),

               array(
                  'id'        => 'el_class',
                  'type'      => 'text',
                  'title'     => t('Extra class name'),
                  'desc'      => t('Style particular content element differently - add a class name and refer to it in custom CSS.'),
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
         return $fields;
      }

      public static function render_content( $attr = array(), $content = '' ){
         extract(gavias_merge_atts(array(
            'title'        => '',
            'currency'     => '',
            'price'        => '',
            'period'       => '',
            'content'      => '',
            'link_title'   => 'Sign Up Now',
            'link'         => '',
            'featured'     => 'off',
            'style'        => 'style-1',
            'el_class'     => '',
            'animate'      => '',
            'animate_delay'   => ''
         ), $attr));

         if($featured == 'on') $el_class .= ' highlight-plan'; 
         if($animate) $el_class .= ' wow ' . $animate; 
         ob_start();
         $link = gavias_get_uri($link);
         ?>
         <?php if($style == 'style-1'){ ?>
            <div class="pricing-one__single <?php print $el_class ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <?php if($featured=='on'){ ?>
                  <div class="pricing-one__featured"><?php print t('POPULAR PACKAGE') ?></div>
               <?php } ?>   
               <div class="pricing-one__content">
                  <div class="pricing-one__wrap">
                     <h3 class="pricing-one__title"><?php print $title; ?></h3>
                     <div class="pricing-one__price">
                        <div class="price-value clearfix">
                           <span class="dollar"><?php print $currency ?></span>
                           <span class="value"><?php print $price; ?></span>
                           <span class="interval"><span class="space">&nbsp;/&nbsp;</span><?php print $period ?></span>
                        </div>
                     </div>
                  </div>
                  <div class="pricing-one__content-inner">
                     <?php if($link){ ?>
                        <div class="pricing-one__signup">
                           <a class="btn-theme" href="<?php print $link; ?>"><?php print $link_title ?></a>
                        </div>
                     <?php } ?> 
                     <?php if($content){ ?>
                        <div class="pricing-one__list">
                           <?php print $content ?>
                        </div>
                     <?php } ?>   
                      
                  </div> 
               </div>      
            </div>
         <?php } ?>

         <?php if($style == 'style-2'){ ?>
            <div class="pricing-two__single <?php print $el_class ?>" <?php print gavias_content_builder_print_animate_wow('', $animate_delay) ?>>
               <?php if($featured=='on'){ ?>
                  <div class="pricing-two__featured"><?php print t('POPULAR') ?></div>
               <?php } ?>   
               <div class="pricing-two__content">
                  <div class="pricing-two__wrap">
                     <h3 class="pricing-two__title"><?php print $title; ?></h3>
                     <div class="pricing-two__price">
                        <div class="price-value clearfix">
                           <span class="dollar"><?php print $currency ?></span>
                           <span class="value"><?php print $price; ?></span>
                        </div>
                        <span class="interval"><?php print $period ?></span>
                     </div>
                  </div>
                  <div class="pricing-two__content-inner">
                     <?php if($link){ ?>
                        <div class="pricing-two__signup">
                           <a class="btn-theme" href="<?php print $link; ?>"><?php print $link_title ?></a>
                        </div>
                     <?php } ?> 
                     <?php if($content){ ?>
                        <div class="pricing-two__list">
                           <?php print $content ?>
                        </div>
                     <?php } ?>   
                      
                  </div> 
               </div>      
            </div>
         <?php } ?>  

   	<?php return ob_get_clean();
      }
   }   
endif;   



