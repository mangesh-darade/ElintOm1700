<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
.modal-body {
max-height: 70vh;
overflow-y: auto;
}
</style>
<script type="text/javascript">
    
    <?php if ($this->session->userdata('remove_tols')) { ?>
    if (localStorage.getItem('toitems')) {
        localStorage.removeItem('toitems');
    }
    if (localStorage.getItem('toshipping')) {
        localStorage.removeItem('toshipping');
    }
    if (localStorage.getItem('toref')) {
        localStorage.removeItem('toref');
    }
    if (localStorage.getItem('to_warehouse')) {
        localStorage.removeItem('to_warehouse');
    }
    if (localStorage.getItem('tonote')) {
        localStorage.removeItem('tonote');
    }
    if (localStorage.getItem('from_warehouse')) {
        localStorage.removeItem('from_warehouse');
    }
    if (localStorage.getItem('todate')) {
        localStorage.removeItem('todate');
    }
    if (localStorage.getItem('tostatus')) {
        localStorage.removeItem('tostatus');
    }
    <?php $this->sma->unset_data('remove_tols');
} ?>
    var count = 1, an = 1, product_variant = 0, shipping = 0,
        product_tax = 0, total = 0,
        tax_rates = <?php echo json_encode($tax_rates); ?>, toitems = {},
        audio_success = new Audio('<?= $assets ?>sounds/sound2.mp3'),
        audio_error = new Audio('<?= $assets ?>sounds/sound3.mp3');
    $(document).ready(function () {
        <?php if ($Owner || $Admin  || $GP['transfers-date']) { ?>
        if (!localStorage.getItem('todate')) {
            $("#todate").datetimepicker({
                format: site.dateFormats.js_ldate,
                fontAwesome: true,
                language: 'sma',
                weekStart: 1,
                todayBtn: 1,
                autoclose: 1,
                todayHighlight: 1,
                startView: 2,
                forceParse: 0
            }).datetimepicker('update', new Date());
        }
        $(document).on('change', '#todate', function (e) {
            localStorage.setItem('todate', $(this).val());
        });
        if (todate = localStorage.getItem('todate')) {
            $('#todate').val(todate);
        }
        <?php } ?>
        ItemnTotals();
        $("#add_item").autocomplete({
            //source: '<?= site_url('transfers/suggestions'); ?>',
            source: function (request, response) {
                if (!$('#from_warehouse').val()) {
                    $('#add_item').val('').removeClass('ui-autocomplete-loading');
                    bootbox.alert('<?=lang('Please Select Warehouse');?>');
                    $('#add_item').focus();
                    return false;
                }
				//alert($("#from_warehouse").val());
                $.ajax({
                    type: 'get',
                    url: '<?= site_url('transfers/suggestions'); ?>',
                    dataType: "json",
                    data: {
                        term: request.term,
                        warehouse_id: $("#from_warehouse").val(),
                         warehouse_2: $("#to_warehouse").val(),
                    },
                    success: function (data) {
                        response(data);
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
            
               
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    //audio_error.play();
                    if ($('#from_warehouse').val()) {
                        bootbox.alert('<?= lang('no_match_found') ?>', function () {
                            $('#add_item').focus();
                        });
                    } else {
                        bootbox.alert('<?= lang('please_select_warehouse') ?>', function () {
                            $('#add_item').focus();
                        });
                    }
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    //audio_error.play();
                    bootbox.alert('<?= lang('no_match_found') ?>', function () {
                        $('#add_item').focus();
                    });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');

                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.options) {
                    product_option_model_call(ui.item);
                    $(this).val('');
                    return true;
                }
                if (ui.item.id !== 0) {
                    var row = add_transfer_item(ui.item);
					//console.log(row);
                    if (row)
                        $(this).val('');
                } else {
                    //audio_error.play();
                    bootbox.alert('<?= lang('no_match_found') ?>');
                }
            }
        });
        $('#add_item').bind('keypress', function (e) {
            if (e.keyCode == 13) {
                e.preventDefault();
               // $(this).autocomplete("search");
            }
        });

        var to_warehouse;
        $('#to_warehouse').on("select2-focus", function (e) {
            to_warehouse = $(this).val();
            
        
            
        }).on("select2-close", function (e) {
            if ($(this).val() != '' && $(this).val() == $('#from_warehouse').val()) {
                $(this).select2('val', to_warehouse);
                            

                bootbox.alert('<?= lang('please_select_different_warehouse') ?>');
            }
        });
        var from_warehouse;
        $('#from_warehouse').on("select2-focus", function (e) {
            from_warehouse = $(this).val();
        }).on("select2-close", function (e) {
            if ($(this).val() != '' && $(this).val() == $('#to_warehouse').val()) {
                $(this).select2('val', from_warehouse);
                bootbox.alert('<?= lang('please_select_different_warehouse') ?>');
            }
        });

    });
</script>
<script>
  $(document).ready(function () {
     // Display List 
        var warehouse_name;
       var display_list =  $('#display_product').val();
       if(display_list=='warehouse_product'){
            block_view('show','#search_product');
            block_view('hide','#product_list');
            var get_warehouse = $('#from_warehouse').val();
            product_get_list(get_warehouse);
        }else{
           block_view('hide','#product_list');
           block_view('show','#search_product');
           
        }
        
      if($('#display_product_search').prop("checked")==true){
            block_view('show','#search_product');
            block_view('hide','#product_list');
        }else{
            block_view('hide','#search_product');
            block_view('show','#product_list');
        }
        
       $('#display_product').change(function(){
            if($(this).val()=='warehouse_product'){
                if (!$('#from_warehouse').val()) {
                    bootbox.alert('<?=lang('Please Select Warehouse');?>');
                   
                }
                    block_view('hide','#search_product');
                    block_view('show','#product_list');
					customPagination(1);

               var get_warehouse_form = $('#from_warehouse').val();
                var get_warehouse_to = $('#to_warehouse').val();
                document.getElementById('ajaxCall').style.display = 'block';
                setTimeout(function () {
                    product_get_list(get_warehouse_form,get_warehouse_to);
                }, 1);
               
            }else if($(this).val()=='search_product'){
                $('.EachProduct').prop('checked', false);
                block_view('show','#search_product');
                block_view('hide','#product_list');
                $('.Product_Tag_Box').html('');
            }
        });
        
         // Werehouse Change
        $('#from_warehouse').change(function(){
            toitems = {};
	    $("#toTable tbody").empty();
	    $('#toTable tfoot').empty();
	    $('#total').text('');
	    $('#titems').text('');
            $('#ttax1').text('');
	    $('#gtotal').text('');
	    localStorage.removeItem('toitems');
	    $("#display_product").select2("val", "search_product");
	    block_view('hide','#product_list');
            var  warehouse_form = $("#from_warehouse option:selected").text();
            var  warehouse_to = $("#to_warehouse option:selected").text();

            $('.warehouse_form1').html('<br/>('+warehouse_form+')');
            $('.warehouse_to1').html('<br/>('+warehouse_to+')');
             
            $('#warehouse_form2').html('<br/>('+warehouse_form+')');
            $('#warehouse_to2').html('<br/>('+warehouse_to+')');
            
            $('#stock_1').html('<br/>('+warehouse_form+')');
            $('#stock_2').html('<br/>('+warehouse_to+')');
            //warehouse_form
            var get_warehouse = $(this).val();
            var get_warehouse_to =$('#to_warehouse').val();
//            if(get_warehouse_to==false){
//                 bootbox.alert("Please Select Werehouse To");
//            }else{

               /* document.getElementById('ajaxCall').style.display='block';
                setTimeout(function(){ 
                  product_get_list(get_warehouse,get_warehouse_to);
                 },1); */
//            }    
        });
        
        $('#to_warehouse').change(function(){
			block_view('hide','#product_list');
			$("#display_product").select2("val", "search_product");
             var  warehouse_form = $("#from_warehouse option:selected").text();
            var  warehouse_to = $("#to_warehouse option:selected").text();

            $('#warehouse_form1').html('<br/>('+warehouse_form+')');
            $('#warehouse_to1').html('<br/>('+warehouse_to+')');
            
            $('#warehouse_form2').html('<br/>('+warehouse_form+')');
            $('#warehouse_to2').html('<br/>('+warehouse_to+')');
            
              $('#stock_1').html('<br/>('+warehouse_form+')');
            $('#stock_2').html('<br/>('+warehouse_to+')');
            var get_warehouse = $(this).val();
            var get_warehouse_form =$('#from_warehouse').val();
          if(get_warehouse_form==false){
                 bootbox.alert("Please Select Werehouse From");
           }else{
           var display_product = $('#display_product').val();
	        if(display_product=='search_product'){
                var base_path = window.location.pathname;
		var geturl_path = base_path.split("/");
		var url_pass = window.location.origin+'/'+geturl_path[1]+'/getstockwarehouse';
		$('.each_tr').each(function(){
			var TrId = this.id;
			var SplitId = TrId.split('_');
			var PrRowNo = SplitId[1];
			console.log(PrRowNo);
			var ItemOption = $('#ItemOption_'+PrRowNo).val();
			var PrItemId = $('#PrItemId_'+PrRowNo).val();
			$.ajax({
				type:'ajax',
				dataType:'json',
				method:'Get',
				data:{'warehouse2': get_warehouse, 'product':PrItemId,'vartient':ItemOption},
				url:url_pass,
				async:false,
				success:function(result){
					getstock_2 = (result==null)?'0':result;
					$('.stock_2_'+PrRowNo).text(formatDecimal(getstock_2));
				},error:function(){
					console.log('error');
				}
				 
			});
				 });
			   }
            /*  document.getElementById('ajaxCall').style.display='block';
              setTimeout(function(){ 	
              		product_get_list(get_warehouse_form,get_warehouse);
              },1); */
            }   
        });
        
        
        
        // End Werehouse Change
         
        function product_get_list(){
           
            $.ajax({
                type:'ajax',
                dataType:'json',
                method:'get',
                url:'<?= site_url('transfers/getTransferProduct/') ?>'+arguments[0]+'/'+arguments[1],
                async:false,
                success:function(result){
                  //console.log(result);
                  setTimeout(function(){ $('#ajaxCall').hide(); }, 2000);
                    var  warehouse_form = $("#from_warehouse option:selected").text();
                    var  warehouse_to = $("#to_warehouse option:selected").text();
                    var htmlset =' <table id="qaTable2" class="table  table-bordered table-condensed table-hover table-striped dataTable">';
                        htmlset +='<thead>';
                            htmlset +='<tr>';
                                htmlset +='<th style="min-width:30px; width: 30px; text-align: center;">';
                                    htmlset +='<span class="select_all"> <input class="checkbox checkft input-xs " type="checkbox" name="check" id="select_all"/></span>';
                                htmlset +='</th>';
                                htmlset +='<th><?= lang("product_name") . " (" . lang("product_code") . ")" ?></th>';
                                htmlset +='<th class="col-md-2" ><?= lang('Stock'); ?><span id="warehouse_form1"><br/>('+warehouse_form+') </span></th>';
                                htmlset +='<th class="col-md-2" ><?= lang('Stock'); ?><span id="warehouse_to1"><br/>('+warehouse_to+')</span></th>';
                                <?php if ($Settings->product_expiry) { ?>
                                htmlset +='<th class="col-md-2"> <?=$this->lang->line("expiry_date")?></th>';
                                <?php  } ?>
                                <?php if ($Settings->product_batch_setting) { ?>
                                htmlset +='<th class="col-md-2"> <?=$this->lang->line("product_batch_setting")?></th>';
                                <?php  } ?>
                                htmlset +='<th class="col-md-1"><?= lang("net_unit_cost"); ?></th>';
                                htmlset +='<th class="col-md-1"><?= lang("quantity"); ?></th>';
                                <?php if ($Settings->tax1) { ?>
                                     htmlset +='<th class="col-md-1"><?= $this->lang->line("product_tax")?></th>';
                                <?php } ?>
                                htmlset +='<th><?= lang("subtotal"); ?> (<span class="currency"><?= $default_currency->code ?></span>) </th>';
                            htmlset +='</tr>';
                        htmlset +='</thead>';
                        htmlset +='<tbody>';
                    if(result!=''){  
                        var i=0;
						var SR=1;
                        for(i=0;i<result.length;i++){
                             var warehouse2_quantity = result[i].item.werehouse_2_quantity;
                            //var warehouse2_quantity =result[i].item.warehouse_2_quantity==null?'0':result[i].item.warehouse_2_quantity;
                            var product_tax='0';
                            var item_cost=0;
                            var unit_cost =result[i].item.cost;
                             var pr_tax = result[i].item.tax_rate;
                             var pr_tax_val = 0, pr_tax_rate = 0;
                               if (site.settings.tax1 == 1) {
                                   if (pr_tax !== false) {
                                       if (result[i].item.tax_type == 1) {
                                           if (result[i].item.tax_method == '0') {
                                               pr_tax_val = formatDecimal(((unit_cost) * parseFloat(result[i].item.rate)) / (100 + parseFloat(result[i].item.rate)), 4);
                                               pr_tax_rate = formatDecimal(result[i].item.rate) + '%';
                                           }else{
                                               pr_tax_val = formatDecimal(((unit_cost) * parseFloat(result[i].item.rate)) / 100, 4);
                                               pr_tax_rate = formatDecimal(result[i].item.rate) + '%';
                                           }
                                       }else if(result[i].item.tax_type == 2){
                                            pr_tax_val = parseFloat(result[i].item.rate);
                                            pr_tax_rate = result[i].item.rate;
                                       }
                                        product_tax = pr_tax_val * 1;
                                        
                                   }
                                   item_cost = result[i].item.tax_method == '0' ? formatDecimal(unit_cost-pr_tax_val, 4) : formatDecimal(unit_cost);
                                   
                               }
                  
                          
                               
                               var pass_variant=''
                                if(Object.keys(result[i].variant).length != 0){
                                        var passvariant; var k=0;
//                                        var   pass_variant='<select name="variant[]"  id="poption_'+result[i].item.id+'"  class="form-control select rvariant input-xs">';
                                            for(k=0;k<Object.keys(result[i].variant).length;k++ ){
                                            pass_variant +='<option value="'+result[i].variant[k].id+'" >'+result[i].variant[k].name+'</option>';

                                            }   
//                                            pass_variant= passvariant ;  
                               
                                }else{
                                  
                                  pass_variant = '<option>N/A</option>';
                                }
                                    
                                var getunits=''; var variant_val='';var variant_id = 0;
                                if(Object.keys(result[i].units).length !=0){
                                    var j=0;
                                    for(j=0;j<Object.keys(result[i].units).length; j++){
                                        getunits += '<option value="'+result[i].units[j].id+'">'+result[i].units[j].name+'</option>';
                                    }   
                                
                                }
                                if(result[i].item.varentid != null){
                                  variant_id = '_'+result[i].item.varentid+'';
                                  //variant_val = '-('+result[i].item.option+')';
                                }else{
                                  variant_id = '_'+variant_id+'';
                                }

                                if(result[i].item.option != null){
                                  
                                  variant_val = '-('+result[i].item.option+')';
                                }
                                var row_no = (new Date).getTime();
                                //console.log(result[i].item.varentid);

                                var checkdesable = (result[i].item.quantity >= 1)?'':'disabled';
                               // var checkdesable = 'FALSE';  //(result[i].item.quantity<=0)?'TRUE':'FALSE';
                                htmlset+='<tr id="row_' + row_no + '" data-item-id="'+result[i].item.id+'" class="row_' +result[i].item.id+ ' sr_tr_row sr_tr_'+SR+'">';
                                
                                htmlset+='<td ><div style="display:none" id="passunites_'+result[i].item.id+'" ><select name="passunit"  class="form-control select rvariant input-xs">'+getunits+'</select> </div> <div style="display:none" id="passvariant_'+result[i].item.id+'"><select name="variant"  id="poption_'+result[i].item.id+'" onChange="getvart('+result[i].item.varentid+', this.value);" class="form-control select ">'+pass_variant+'</select></div>';
                               
                                htmlset+='<input '+checkdesable+'  class="checkbox  multi-select input-xs EachProduct" type="checkbox" onclick="myfunction(&#34;'+result[i].item.id+''+variant_id+'&#34;)" value="'+result[i].item.id+''+variant_id+'" name="val[]" id="check_box_'+result[i].item.id+''+variant_id+'" />';
                               
                                 htmlset+='</td>';

                                htmlset+='<td ><label for="check_box_'+result[i].item.id+''+variant_id+'" style="font-weight:normal !important">'+result[i].item.name+'('+result[i].item.code+')'+variant_val+'</label><input name="product_id[]" type="hidden" disabled="ture" id="product_id_'+result[i].item.id+'" class="rid allcheck" value="'+result[i].item.id+'">';

                                htmlset+='<input name="product_type[]" type="hidden" disabled="ture" id="product_type_'+result[i].item.id+''+variant_id+'" class="rtype allcheck" value="'+result[i].item.type+'">';

                                htmlset+='<input name="product_code[]" type="hidden" disabled="ture" id="product_code_'+result[i].item.id+''+variant_id+'" class="rcode allcheck" value="'+result[i].item.code+'">';

                                htmlset+='<input name="product_name[]" type="hidden" disabled="ture" id="product_name_'+result[i].item.id+''+variant_id+'" class="rname allcheck" value="'+result[i].item.name.toLowerCase()+'">';

                                htmlset+='<input name="product_option[]" disabled="ture" id="product_option_'+result[i].item.id+''+variant_id+'"  type="hidden" class="roption allcheck" value="'+result[i].item.varentid+'">   <i class="pull-right fa fa-edit tip tointer " onclick="edit_row(&#34;'+result[i].item.id+''+variant_id+'&#34;)" title="Edit" style="cursor:pointer;"></i></td>';

                                htmlset+='<td class="text-right" id="vartstock1_' +result[i].item.varentid+ ' ">'+ formatDecimal(result[i].item.quantity)+'</td>';
                                htmlset+='<td class="text-right" id="vartstock2_' +result[i].item.varentid+ '">'+ formatDecimal(warehouse2_quantity)+'</td>';
                                 <?php if ($Settings->product_expiry) { ?>
                                htmlset+='<td><input class="form-control date rexpiry allcheck" name="expiry[]" autocomplete="off" disabled="ture" type="text" value="" data-id="'+result[i].item.id+''+variant_id+'" data-item="3" id="expiry_'+result[i].item.id+''+variant_id+'"></td>';
                                 <?php } ?>
                                 <?php if ($Settings->product_batch_setting) { ?>
                                htmlset+='<td><input list="batches" class="form-control" name="pbatch_number" id="pbatch_number"><datalist id="batches"></td>';
                                <?php } ?>
                                htmlset+='<td class="text-right"><span id="itemcostshow'+result[i].item.id+''+variant_id+'">'+formatMoney(item_cost)+'</span><input class="form-control input-sm text-right rcost allcheck" name="net_cost[]" disabled="ture" type="hidden" id="net_cost_'+result[i].item.id+''+variant_id+'" value="'+item_cost+'">';

                                htmlset+='<input class="rucost allcheck" name="unit_cost[]" disabled="ture"  id="unit_cost_'+result[i].item.id+''+variant_id+'" type="hidden" value="'+result[i].item.cost+'">';

                                htmlset+='<input class="realucost allcheck" name="real_unit_cost[]" disabled="ture" id="real_unit_cost_'+result[i].item.id+''+variant_id+'"  type="hidden" value="'+result[i].item.cost+'"</td>';

                                htmlset+='<td><input name="quantity_balance[]" type="hidden" class="rbqty allcheck" disabled="ture" id="quantity_balance_'+result[i].item.id+''+variant_id+'" value="0">';

                                htmlset+='<input name="ordered_quantity[]" type="hidden" class="roqty allcheck" disabled="ture" id="ordered_quantity_'+result[i].item.id+''+variant_id+'" value="0">';

                                htmlset+='<input class="form-control text-center allcheck" tabindex="2" name="quantity[]" type="number" value="1" data-id="'+result[i].item.id+'" data-item="3" id="quantity_'+result[i].item.id+''+variant_id+'" disabled="ture" onchange="change_quantity(&#34;'+result[i].item.id+''+variant_id+'&#34;)">';

                                htmlset+='<input name="product_unit[]" disabled="ture" id="product_unit_'+result[i].item.id+''+variant_id+'" type="hidden" class="runit allcheck" value="'+result[i].item.unit+'">';

                                htmlset+='<input name="product_base_quantity[]" disabled="ture" type="hidden" id="rbase_qty_'+result[i].item.id+''+variant_id+'" class="rbase_quantity allcheck" value="1"></td>';
                                <?php if ($Settings->tax1) { ?>
                                htmlset+='<td class="text-right">('+formatDecimal(result[i].item.rate)+'%)<br/><span id="total_tax_'+result[i].item.id+''+variant_id+'">'+formatMoney(product_tax)+'</span><input type="hidden" class="allcheck" name="tax_values" disabled="ture" id="tax_values_'+result[i].item.id+''+variant_id+'" value="'+pr_tax_val+'"> <input class="form-control input-sm text-right rproduct_tax allcheck" name="product_tax[]" type="hidden" disabled="ture" id="product_tax_'+result[i].item.id+''+variant_id+'" value="'+result[i].item.tax_rate+'"></td>';

                                <?php } ?>
                                htmlset+='<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' +result[i].item.id+ ''+variant_id+'">'+formatMoney((parseFloat(item_cost) + parseFloat(product_tax)) * 1 )+'</span></td>';
                                htmlset+='</tr>';
                                
                                
                               SR++;
                        }
						customPagination(1);
                    }else{
                        htmlset+='<tr>';
                             htmlset+='<td colspan="7" class="text-center"> Product Not Found</td>';
                        htmlset+='</tr>';
                    }
                    htmlset +='</tbody>';
                    htmlset +='</table>';
                    

                    
                    $('#show_data').html(htmlset);
                     /*   $('.qaTable2').DataTable({ 
                      "destroy": true, //use for reinitialize datatable
                   });*/

                   
                },error:function(){
                    console.log('error');
                }
            });
            
        
            
        } 
         
  });   
  
   // Block List Function
        function block_view(){
           
            switch(arguments[0]){
                case 'show':
                        $(arguments[1]).show();
                    break;
                    
                case 'hide':
                        $(arguments[1]).hide();
                    break;
            }
        }
        window.onload = function() {
           if (localStorage.getItem('to_warehouse')) {
                localStorage.removeItem('to_warehouse');
            }
           if (localStorage.getItem('from_warehouse')) {
                localStorage.removeItem('from_warehouse');
            } 
        }
       
      
        function customPagination(PageCounter){
			var TrCount = $('#qaTable2').find('tbody').find('.sr_tr_row').length;
			var CalTrPage = TrCount/10;
			var EndPageCounter = parseInt(PageCounter)+parseInt(10);
			if(Number.isInteger(CalTrPage)){
			}else{
				CalTrPage = parseInt(parseInt(CalTrPage))+parseInt(1);
			}
			//alert(PageCounter+' bb '+CalTrPage);
			if(parseInt(PageCounter)<parseInt(CalTrPage)){
				$('.EachLi').removeClass('active');
			    $('.sr_tr_row').hide();
				var LiHtml='';
				if(CalTrPage>10){
					var  NextLi = "'Next'";
					var  PreviousLi = "'Previous'";
					LiHtml +='<li id="LiPrevious"><a href="javascript:void(0);" class="LiPrevious" onclick="return showRecords('+PreviousLi+')">Previous</a></li>';
				}
				
				for(var iLi=PageCounter; iLi<=CalTrPage; iLi++){
					if(iLi<EndPageCounter)
						LiHtml +='<li class="CustomLi"><a href="javascript:void(0);" class="EachLi Li_'+iLi+'" onclick="return showRecords('+iLi+')">'+iLi+'</a></li>';
					else
						break;
				}
				if(CalTrPage>10){
					LiHtml +='<li id="LiNext"><a href="javascript:void(0);" class="LiNext" onclick="return showRecords('+NextLi+')">Next</a></li>';
				}
				//console.log(LiHtml);
				$('.custom_pagination').html(LiHtml);
				var ActivePage = $('#PageActive').val();
				 showRecords(PageCounter);
			}
		}
        function showRecords(ActivePage){
			
			if(ActivePage=='Next'){
				var LiNext = $('#LiNext').prev().find('a').text();
				var PageCounter = parseInt(LiNext)+parseInt(1);
				
				customPagination(PageCounter);
			}
			else if(ActivePage=='Previous'){
				var LiPrevious = $('#LiPrevious').next().find('a').text();
				var PageCounter = LiPrevious;
				if(LiPrevious>1)
				PageCounter = parseInt(LiPrevious)-parseInt(10);
				customPagination(PageCounter);
				
			}else{
				$('.EachLi').removeClass('active');
			    $('.sr_tr_row').hide();
				var EndLimit= ActivePage*10;
				var StartLimit= EndLimit-9;
				for(StartLimit; StartLimit<=EndLimit; StartLimit++){
					//console.log('StartLimit '+StartLimit);
					$('.sr_tr_'+StartLimit).show();
				}
				$('.Li_'+ActivePage).addClass('active');
				$('#PageActive').val(ActivePage);
			}
			
		}
       function myfunction(get){
            if($('#check_box_'+get).is(":checked")){
           
            boxdisabled('FALSE','#quantity_'+get);
            boxdisabled('FALSE','#expiry_'+get);
            boxdisabled('FALSE','#batches_'+get);
            boxdisabled('FALSE','#product_id_'+get);
            boxdisabled('FALSE','#product_type_'+get);
            boxdisabled('FALSE','#product_code_'+get);
            boxdisabled('FALSE','#product_name_'+get);
            boxdisabled('FALSE','#product_option_'+get);
            boxdisabled('FALSE','#net_cost_'+get);
            boxdisabled('FALSE','#unit_cost_'+get);
            boxdisabled('FALSE','#real_unit_cost_'+get);
            boxdisabled('FALSE','#quantity_balance_'+get);
            boxdisabled('FALSE','#ordered_quantity_'+get);
            boxdisabled('FALSE','#quantity_'+get);
            boxdisabled('FALSE','#product_unit_'+get);
            boxdisabled('FALSE','#rbase_qty_'+get);
            boxdisabled('FALSE','#product_tax_'+get);
			
        }else{

            boxdisabled('TRUE','#quantity_'+get);
            boxdisabled('TRUE','#expiry_'+get);
            boxdisabled('FALSE','#batches_'+get);
            boxdisabled('TRUE','#product_id_'+get);
            boxdisabled('TRUE','#product_type_'+get);
            boxdisabled('TRUE','#product_code_'+get);
            boxdisabled('TRUE','#product_name_'+get);
            boxdisabled('TRUE','#product_option_'+get);
            boxdisabled('TRUE','#net_cost_'+get);
            boxdisabled('TRUE','#unit_cost_'+get);
            boxdisabled('TRUE','#real_unit_cost_'+get);
            boxdisabled('TRUE','#quantity_balance_'+get);
            boxdisabled('TRUE','#ordered_quantity_'+get);
            boxdisabled('TRUE','#quantity_'+get);
            boxdisabled('TRUE','#product_unit_'+get);
            boxdisabled('TRUE','#rbase_qty_'+get);
            boxdisabled('TRUE','#product_tax_'+get);
            document.getElementById('rbase_qty_'+get).value=1;
            document.getElementById('quantity_'+get).value=1;
            document.getElementById('expiry_'+get).value='';
        }
		selectProductWarehouse();
    } 
    function removeProduct(Id){
		$('.ProductTag_'+Id).remove();
		$('#check_box_'+Id).prop('checked', false);
		myfunction(Id);
	}
    function boxdisabled(section,sectionid){
        switch(section){
            case 'TRUE':
                    $(sectionid).attr('disabled', true);
                break;
            
            case 'FALSE':
                    $(sectionid).attr('disabled', false);
                break;
        }
        
    }
    function resetProductWarehouse(){
		$('#search_product_warehouse').val('');
		$('.custom_pagination').show();
		customPagination(1);
	}
    function searchProductWarehouse(){
		var search_product_warehouse = $('#search_product_warehouse').val().toLowerCase();
		if(search_product_warehouse.length!=''){
			$('.sr_tr_row').hide();
			$('.custom_pagination').hide();
		    $('.sr_tr_row').find( "input[value*='"+search_product_warehouse+"']" ).parent().parent().show();
		}else{
			$('.custom_pagination').show();
			customPagination(1);
		}
	}
    function selectProductWarehouse(){
		// Totals calculations after item addition
		var count = 1;
        var an = 1;
		var total = 0;
		var product_tax = 0;
		$('.Product_Tag_Box').html('');
		$('.EachProduct').each(function(){
			var Id = $(this).attr('id');
            //console.log(Id);
			if($('#'+Id).is(':checked')){
				var SplitId =  Id.split('_');
		             var MainId = SplitId[2] + '_' + SplitId[3]; 
                //console.log(MainId);
				var item_cost = $('#net_cost_'+MainId).val();
               		var item_qty = $('#quantity_'+MainId).val();
				var pr_tax_val = $('#tax_values_'+MainId).val();
				var product_name = $('#product_name_'+MainId).val();
				//console.log('item_cost '+item_cost+' item_qty '+item_qty+' pr_tax_val '+pr_tax_val+'product_name'+product_name);
				total += formatDecimal(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(item_qty)), 4);
				count += parseFloat(item_qty);
				an++;
				product_tax += pr_tax_val * item_qty;
                                var main_id = "'"+MainId+"'";
				$('.Product_Tag_Box').append('<span class="Product_Tag ProductTag_'+MainId+'">'+product_name+' <a href="javascript:void(0);" onclick="return removeProduct('+main_id +');">X</a></span>');
			}
		
		});
                var shipping = ($('#tship_In').val()!='') ? parseFloat($('#tship_In').val()) : 0;

		var gtotal = total + shipping;
                $('#total_warProduct').val(total);
		$('#total').text(formatMoney(total));
		$('#titems').text((an-1)+' ('+(parseFloat(count)-1)+')');
		if (site.settings.tax1) {
			$('#ttax1').text(formatMoney(product_tax));
		}
		$('#gtotal').text(formatMoney(gtotal));
		if (an > parseInt(site.settings.bc_fix) && parseInt(site.settings.bc_fix) > 0) {
			$("html, body").animate({scrollTop: $('#sticker').offset().top}, 500);
			$(window).scrollTop($(window).scrollTop() + 1);
		}
	}
    
    function change_quantity(get_id){
        var get_value = $('#quantity_'+get_id).val();
       if (!is_numeric(get_value)) {
            var get_value = 1;
            $('#quantity_'+get_id).val('1')
            bootbox.alert("Unexpected value provided!");
       }
       var value_tax = $('#tax_values_'+get_id).val();
       var unit_cost = $('#net_cost_'+get_id).val();

       var total_tax_value = parseFloat(value_tax) * parseFloat(get_value);
       $('#total_tax_'+get_id).html(formatMoney(total_tax_value));
       var total_product_value = parseFloat(unit_cost) * parseFloat(get_value);
       var sub_total = parseFloat(total_product_value )+ parseFloat(total_tax_value);
       $('#subtotal_'+get_id).html(formatMoney(sub_total))
       document.getElementById('rbase_qty_'+get_id).value=get_value;
       selectProductWarehouse();
    }
    
     // Function Edit Row 
      function edit_row(get_row_id){
        //var get_row_id = arguments[0];
        var SplitId =  get_row_id.split('_');
        var MainId = SplitId[0];
        var product_name = $('#product_name_'+get_row_id).val();
        var product_code = $('#product_code_'+get_row_id).val();
        var product_quantity = $('#quantity_'+get_row_id).val();
        var produnct_unit = $('#product_unit_'+get_row_id).val();
        var product_cost = $('#net_cost_'+get_row_id).val();
        var unit_pass = document.getElementById('passunites_'+MainId).innerHTML; 
        
        $('#prModalLabelte').html(product_name+' ('+product_code+')');
        document.getElementById('pquantityte').value=product_quantity;
        $('#punits-divte').html(unit_pass);
        document.getElementById('ppricete').value=formatDecimal(product_cost);
        document.getElementById('editrowid').value=get_row_id; 
        var node = document.getElementById('passvariant_'+MainId).innerHTML;

        $('#poptions-divte').html(node);
       
       $('#prModaltable').show();
    }
     // End Function Edit Row
     // Fucntion Close Model
     function close_model(){
          $('#prModaltable').hide();
          $('#prModal').hide();
     }
     // End Function Close 
     
    function submit_form(){
      
      var editformdata = $("#edititemdata").serializeArray();
      var quantity = editformdata[0].value;
      var row_id = editformdata[4].value;
      var varent_id = editformdata[7].value;
     
      document.getElementById('quantity_'+row_id).value=editformdata[0].value;
      document.getElementById('product_unit_'+row_id).value=editformdata[1].value;
      document.getElementById('net_cost_'+row_id).value=editformdata[3].value;
      //console.log(varent_id);
       
      $('#vartstock1_'+varent_id).text(editformdata[5].value);
      $('#vartstock2_'+varent_id).text(editformdata[6].value);
      

      $('#itemcostshow'+row_id).html(formatMoney(editformdata[3].value));
      $('#prModaltable').hide();

      /*12-17-2019 for quatity change product quantity*/
      var value_tax = $('#tax_values_'+row_id).val();
      var unit_cost = $('#net_cost_'+row_id).val();

      var total_tax_value = parseFloat(value_tax) * parseFloat(quantity);
      $('#total_tax_'+row_id).html(formatMoney(total_tax_value));
      var total_product_value = parseFloat(unit_cost) * parseFloat(quantity);
      var sub_total = parseFloat(total_product_value )+ parseFloat(total_tax_value);
      $('#subtotal_'+row_id).html(formatMoney(sub_total))
      document.getElementById('rbase_qty_'+row_id).value = quantity;
      /**/
      selectProductWarehouse();
    }
    /***/
    function getvart(varent_id, option_value){
   
    var qtyw1=0; var qtyw2=0;
    var vartient = option_value;
   // console.log(varent_id);
    //console.log(vartient);
    var from_warehouse = $("#from_warehouse option:selected").val();
   // console.log(from_warehouse);
    var to_warehouse = $("#to_warehouse option:selected").val();
   // console.log(to_warehouse);
   
    $.ajax({
              type:'ajax',
              dataType:'json',
              method:'Get',
              data:{'from_warehouse': from_warehouse, 'to_warehouse': to_warehouse, 'vartient': vartient},
              url:'<?= site_url('transfers/getQuantity'); ?>',
              async:false,
              success:function(data){
                //console.log(data);
                if(data[0]){
                  qtyw1 = parseFloat(data[0]['quantity']);
                }
                
                if(data[1]){
                  qtyw2 = parseFloat(data[1]['quantity']);
                }
                 $('#vartientId').val(varent_id);
                $('#warhv1qty').val(qtyw1);
                $('#warhv2qty').val(qtyw2);
            }
    });
    }

 /***/
</script>

<style>
.btn-prni span {
    display: table-cell;
    height: 45px;
    line-height: 15px;
    vertical-align: middle;
    text-transform: uppercase;
    width: 10.5%;
    min-width: 94px;
    overflow: hidden;
    color: #000;
}

/* Set the max height and enable scrolling for the modal body */
.modal-body {

    max-height: 70vh;
    /* Adjust as needed */
    overflow-y: auto;
}

.modal-body table td {
    text-align: center;
}

.quickchange::-webkit-inner-spin-button,
.quickchange::-webkit-outer-spin-button {
    -webkit-appearance: none !important;
    margin: 0 !important;
}

.quickchange {
    -moz-appearance: textfield !important;
}

.width-setting {
    text-align: right;
    /* width: 60%; */
    border-radius: 0.3rem !important;
}

.w-50 {
    width: 50%;
}

.w50-center {
    display: flex;
    justify-content: center;
    width: 100%;
}

.table-border {
    border: 1px solid #ccc;
}

.disp-flx {
    display: flex;
    align-items: center;
    height: 6.5rem;
    justify-content: end;
}

.custom-setting {
    padding: 0.5rem;
    margin: 0.7rem;
    text-align: end;
    width: 60%;
}

.text-right {
    text-align: end;
}

.text-rightimp {
    text-align: end;
}

.cust-marginset {
    margin-top: 0.7rem;
}

.w25-center {
    width: 15%;
}

.w25-right {
    width: 20%;
}

.w-25 {
    width: 20%;
}
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i><?= lang('add_transfer'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?php echo lang('enter_info'); ?></p>
                <?php
                $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                echo form_open_multipart("transfers/add", $attrib)
                ?>
                <input type="hidden" name="PageActive" id="PageActive" value="1">
                <input type="hidden" name="pageAction" id="pageAction" value="add_transfer">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row">
                        <?php if ($Owner || $Admin  || $GP['transfers-date']) { ?>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <?= lang("date", "todate"); ?>
                                    <?php echo form_input('date', (isset($_POST['date']) ? $_POST['date'] : ""), 'class="form-control input-tip datetime" id="todate" required="required"'); ?>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("reference_no", "ref"); ?>
                                <?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : $rnumber), 'class="form-control input-tip" id="ref"'); ?>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("status", "tostatus"); ?>
                                <?php
                               
                                if($Owner || $Admin || $this->session->userdata('view_right')=='1'  ){
                                    $post = array('completed' => lang('completed'),/* 'request' => lang('Request'),*/ 'sent' => lang('sent'));

                                }else{
                                    if($GP['transfer_status_completed']){
                                        $post['completed'] = lang('completed');
                                    }
                                    /*if($GP['transfer_status_request']){
                                        $post['request'] = lang('Request');
                                    }*/
                                    if($GP['transfer_status_sent']){
                                        $post['sent'] = lang('sent');
                                    }
                                }
                                echo form_dropdown('status', $post, (isset($_POST['status']) ? $_POST['status'] : ''), 'id="tostatus" class="form-control input-tip select" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("status") . '" required="required" style="width:100%;" ');
                                ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group" style="margin-bottom:5px;">
                                <?= lang("shipping", "toshipping"); ?>
                                <?php echo form_input('shipping', '', 'class="form-control input-tip" id="toshipping"'); ?>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <?= lang("document", "document") ?>
                                <input id="document" type="file" data-browse-label="<?= lang('browse'); ?>" name="document" data-show-upload="false"
                                       data-show-preview="false" class="form-control file">
                                
                            </div>
                        </div>

                       <div class="col-md-12">
                            <div class="panel panel-warning">
                                <div
                                    class="panel-heading"><?= lang('please_select_these_before_adding_product') ?></div>
                                <div class="panel-body" style="padding: 5px;">
                                     <div class="col-md-4">
                                        <div class="form-group">
                                            <?= lang("from_warehouse", "from_warehouse"); ?>
                                            <?php
//                                                    $permisions_werehouse = explode(",", $this->session->userdata('warehouse_id'));
                                              $wh[''] = '';
                                                foreach ($warehouses as $warehouse) {
//                                                    if($Owner || $Admin || $this->session->userdata('view_right')=='1'  ){
//                                                        $wh[$warehouse->id] = $warehouse->name;
//                                                    }else if(in_array($warehouse->id,$permisions_werehouse)){
                                                        $wh[$warehouse->id] = $warehouse->name;
                                                   // }    
                                                }

                                                echo form_dropdown('from_warehouse', $wh, (isset($_POST['from_warehouse']) ? $_POST['from_warehouse'] : ''), 'id="from_warehouse" class="form-control col-sm-4 input-tip select" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("from_warehouse") . '" required="required" style="width:100%;" ');
                                            ?>
                                        </div>
                                        <!--<span class="fa fa-times tip todel"  title="Remove" style="cursor:pointer;position: absolute;"></span>-->
                                    </div>
                                     
                                    
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <?= lang("to_warehouse", "to_warehouse"); ?>
                                            <?php
                                              $permisions_werehouse = explode(",", $this->session->userdata('warehouse_id'));
                                            $whto[''] = '';
                                            foreach ($warehouses as $warehouseto) {
                                                if($Owner || $Admin || $this->session->userdata('view_right')=='1'  ){
                                                    $whto[$warehouseto->id] = $warehouseto->name;
                                                }else if(in_array($warehouseto->id,$permisions_werehouse)){
                                                    $whto[$warehouseto->id] = $warehouseto->name;
                                                }    
                                            }
                                            echo form_dropdown('to_warehouse', $whto, (isset($_POST['to_warehouse']) ? $_POST['to_warehouse'] : ''), 'id="to_warehouse" class="form-control input-tip select" data-placeholder="' . $this->lang->line("select") . ' ' . $this->lang->line("to_warehouse") . '" required="required" style="width:100%;" ');
                                            ?>
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <?= lang("Display Product", "display_product") ?>
<!--                                            <br/>
                                            
                                            <span class="onclickbutton" id="search_prd"><i class="icon fa fa-search" data-placement="left"  title="Search Product"></i> </span>&nbsp 
                                            <span class="onclickbutton" id="prd_list"><i class="icon fa fa-list" data-placement="left"  title="Werehouse Product"></i></span> -->
                                            
                                            <?php 
                                                $list_product =array( 'search_product'=>'Search Product','warehouse_product' =>'Warehouse Product');
                                                     
                                                  echo form_dropdown('product_list', $list_product,$list_product['warehouse_product'] , 'id="display_product" class="form-control input-tip select" data-placeholder="' . lang("select") . ' ' . lang("warehouse") . '" required="required" '.($warehouse_id ? 'readonly' : '').' style="width:100%;"');
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="clearfix"></div>
                        </div>
                        <div class="clearfix"></div>
                            <div id="product_list">
                            <h5 class='text-center' id="title_warehouse" style="text-transform: uppercase;font-weight: bold;"></h5>
                            <div class="col-md-12">
                                <label class="table-label"><?= lang("Order Items"); ?> *</label>
                                 <div style="clear:both"></div>
								<div class="form-group col-md-4">
								<input type="text" name="search_product_warehouse" id="search_product_warehouse" class="form-control" placeholder="Search Product Warehouse">
								</div>
								<div class="form-group col-md-2">
								<input type="button" name="submit_btn_search" id="submit_btn_search" onclick="return searchProductWarehouse();" class="btn btn-primary" value="Search">
								<input type="button" name="submit_btn_reset" id="submit_btn_reset" onclick="return resetProductWarehouse();" class="btn btn-primary" value="Reset">
								</div>
                                <div class="controls table-controls" id="show_data">
                                    <table id="" class="table table-bordered table-condensed table-hover table-striped dataTable">
                                        <thead>
                                            <tr>
                                                <th style="min-width:30px; width: 30px; text-align: center;">
                                                    <span class="select_all"> <input class="checkbox checkft input-xs" type="checkbox" name="check" id="select_all"/></span>
                                                </th>
                                                <th><?= lang("product_name") . " (" . lang("product_code") . ")"; ?></th>
                                                <th class="col-md-2" ><?= lang('Stock'); ?><span id="warehouse_form2"> </span></th>
                                                <th class="col-md-2" ><?= lang('Stock'); ?><span id="warehouse_to2"> </span></th>
                                               <?php
                                                    if ($Settings->product_expiry) {
                                                        echo '<th class="col-md-2">' . $this->lang->line("expiry_date") . '</th>';
                                                    }
                                                ?>
                                                <?php if ((int) $Settings->product_batch_setting) { ?>
                                                    <div class="form-group">
                                                        <label for="pbatch_number" class="col-sm-4 control-label"><?= lang('batch_number') ?></label>
                                                        <div class="col-sm-8" id="batchNo_div" ></div>
                                                    </div>
                                                <?php } ?>
                                                <th class="col-md-1"><?= lang("net_unit_cost"); ?></th>
                                                <th class="col-md-1"><?= lang("quantity"); ?></th>
                                                <?php
                                                    if ($Settings->tax1) {
                                                        echo '<th class="col-md-1">' . $this->lang->line("product_tax") . '</th>';
                                                    }
                                                ?>
                                                <th>
                                                    <?= lang("subtotal"); ?> 
                                                    (<span class="currency"><?= $default_currency->code ?></span>)
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                        
                                    </table>
                                </div>
								<div class="pagination-box">
									<ul class="pagination custom_pagination"></ul>
								</div>
								<div class="Product_Tag_Box">
								</div>
                            </div>
                        </div>
						
                        <div class="clearfix"></div> 
                        <div id="search_product">
                            <div class="col-md-12" id="sticker">
                                <div class="well well-sm">
                                    <div class="form-group" style="margin-bottom:0;">
                                        <div class="input-group wide-tip">
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                <i class="fa fa-2x fa-barcode addIcon"></i></a></div>
                                            <?php echo form_input('add_item', '', 'class="form-control input-lg" id="add_item" placeholder="' . $this->lang->line("add_product_to_order") . '"'); ?>
                                            <?php if($Settings->barcode_scan_camera){ ?>
                                            <div class="input-group-addon" style="padding-left: 10px; padding-right: 10px;">
                                                    <button type="button" class="btn btn-primary" data-toggle="modal" id="scancamerabtn" data-target="#scan_barcode_camera"> <i class="fa fa-camera"></i> Scan </button>
                                                </div>
                                             <?php } ?>
                                        </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>

                            <div class="clearfix"></div>
                                <div class="col-md-12">
                                    <div class="control-group table-group">
                                        <label class="table-label"><?= lang("order_items"); ?></label>

                                        <div class="controls table-controls">
                                            <table id="toTable"
                                           class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                                <thead>
                                                    <tr>
                                                        <th class="col-md-4"><?= lang("product_name") . " (" . $this->lang->line("product_code") . ")"; ?></th>
                                                        <th class="col-md-1"><?= lang(" Stock ") ?>
                                                            <span id="stock_1"> </span>
                                                        </th>
                                                        <th class="col-md-1"><?= lang(" Stock ") ?>
                                                            <span id="stock_2"> </span>
                                                        </th>
                                                        <?php
                                                        if ($Settings->product_expiry) {
                                                            echo '<th class="col-md-2">' . $this->lang->line("expiry_date") . '</th>';
                                                        }
                                                        ?>
                                                        <?php
                                                        if ($Settings->product_batch_setting) {
                                                            echo '<th class="col-md-2">' . $this->lang->line("Product_Batch") . '</th>';
                                                        }
                                                        ?>
                                                        <th class="col-md-1"><?= lang("net_unit_cost"); ?></th>
                                                        <th class="col-md-1"><?= lang("quantity"); ?></th>
                                                        <?php
                                                        if ($Settings->tax1) {
                                                            echo '<th class="col-md-1">' . $this->lang->line("product_tax") . '</th>';
                                                        }
                                                        ?>
                                                        <th><?= lang("subtotal"); ?> (<span
                                                                class="currency"><?= $default_currency->code ?></span>)
                                                        </th>
                                                        <?php if ($GP['product_remove'] || $Owner) { ?>
                                                        <th style="width: 30px !important; text-align: center;"><i class="fa fa-trash-o"  style="opacity:0.5; filter:alpha(opacity=50);"></i></th>
                                                        
                                                    <?php } ?>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                                <tfoot></tfoot>
                                            </table>
                                        </div>
                                    </div>
                               </div>
                            </div>
                            <div class="clearfix"></div> 
                            <div class="col-md-12">
                                <div class="from-group">
                                    <?= lang("note", "tonote"); ?>
                                    <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : ""), 'id="tonote" class="form-control" style="margin-top: 10px; height: 100px;"'); ?>
                                </div>


                                <div
                                    class="from-group"><?php echo form_submit('add_transfer', $this->lang->line("submit"), 'id="add_transfer" disabled="disabled" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                                    <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?></button>
                                </div>
                            </div>
                        </div>
                       
                    </div>
                </div>

                <div id="bottom-total" class="well well-sm" style="margin-bottom: 0;">
                    <table class="table table-bordered table-condensed totals" style="margin-bottom:0;">
                        <tr class="warning">
                            <td><?= lang('items') ?> <span class="totals_val pull-right" id="titems">0</span></td>
                            <td><?= lang('total') ?><input name="total_warProduct" disabled="true"  id="total_warProduct" type="hidden" >  <span class="totals_val pull-right" id="total">0.00</span></td>
                            <td><?= lang('shipping') ?><input name="tship_In" disabled="true"  id="tship_In" type="hidden" ><span class="totals_val pull-right" id="tship">0.00</span></td>
                            <td><?= lang('grand_total') ?> <span class="totals_val pull-right" id="gtotal">0.00</span>
                            </td>
                        </tr>
                    </table>
                </div>

                <?php echo form_close(); ?>

            </div>

        </div>
    </div>
</div>

<div class="modal" id="prModal" tabindex="-1" role="dialog" aria-labelledby="prModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true"><i
                            class="fa fa-2x">&times;</i></span><span class="sr-only"><?=lang('close');?></span></button>
                <h4 class="modal-title" id="prModalLabel"></h4>
            </div>
            <div class="modal-body" id="pr_popover_content">
                <form class="form-horizontal" role="form">
                    <div class="form-group">
                        <label for="pquantity" class="col-sm-4 control-label"><?= lang('quantity') ?></label>

                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="pquantity">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="punit" class="col-sm-4 control-label"><?= lang('product_unit') ?></label>
                        <div class="col-sm-8">
                            <div id="punits-div"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="poption" class="col-sm-4 control-label"><?= lang('product_option') ?></label>
                        <div class="col-sm-8">
                            <div id="poptions-div"></div>
                        </div>
                    </div>
                    <?php if ((int) $Settings->product_batch_setting) { ?>
                        <div class="form-group">
                            <label for="pbatch_number" class="col-sm-4 control-label"><?= lang('batch_number') ?></label>
                            <div class="col-sm-8" >
                            <input type="text" class="form-control" id="batchNo_div">
                            </div>
                        </div>
                    <?php } ?>
                    <div class="form-group">
                        <label for="pprice" class="col-sm-4 control-label"><?= lang('cost') ?></label>

                        <div class="col-sm-8">
                            <input type="text" class="form-control" id="pprice">
                        </div>
                    </div>
                    <input type="hidden" id="old_tax" value=""/>
                    <input type="hidden" id="old_qty" value=""/>
                    <input type="hidden" id="old_price" value=""/>
                    <input type="hidden" id="row_id" value=""/>
                    <input type="hidden" id="warh1qty" value=""/>
                    <input type="hidden" id="warh2qty" value=""/>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="editItem"><?= lang('submit') ?></button>
            </div>
        </div>
    </div>
</div>


<div class="modal" id="prModaltable" tabindex="-1" role="dialog" aria-labelledby="prModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" onclick="close_model()" class="close" data-dismiss="modal"><span aria-hidden="true"><i
                            class="fa fa-2x">&times;</i></span><span class="sr-only"><?=lang('close');?></span></button>
                <h4 class="modal-title" id="prModalLabelte"></h4>
            </div>
            <div class="modal-body" id="pr_popover_content">
                <form class="form-horizontal" role="form" id="edititemdata">
                    <div class="form-group">
                        <label for="pquantity" class="col-sm-4 control-label"><?= lang('quantity') ?></label>

                        <div class="col-sm-8">
                            <input type="text" name="editquantiry" class="form-control" id="pquantityte">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="punit" class="col-sm-4 control-label"><?= lang('product_unit') ?></label>
                        <div class="col-sm-8">
                            <div id="punits-divte"></div>
                        </div>
                    </div>
                    <div class="form-group" style="display:none;">
                        <label for="poption" class="col-sm-4 control-label"><?= lang('product_option') ?></label>
                        <div class="col-sm-8">
                            <div id="poptions-divte"></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="pprice" class="col-sm-4 control-label"><?= lang('cost') ?></label>

                        <div class="col-sm-8">
                            <input type="text" name="editcost" class="form-control" id="ppricete">
                        </div>
                        <input type='hidden' name="rowid" id="editrowid"/>
                        <input type="hidden" name="warhv1qty" id="warhv1qty"    value=""/>
                        <input type="hidden" name="warhv2qty" id="warhv2qty"    value=""/>
                        <input type="hidden" name="vartientId" id="vartientId"  value=""/>
                    </div>
                    <input type="hidden" id="old_taxte" value=""/>
                    <input type="hidden" id="old_qtyte" value=""/>
                    <input type="hidden" id="old_pricete" value=""/>
                    <input type="hidden" id="row_idte" value=""/>
                   
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="submit_form()" id="editItemte"><?= lang('submit') ?></button>
            </div>
        </div>
    </div>
</div>
<!-- Loader -->
<div id="ajaxCall" style="display: none;"><i class="fa fa-spinner fa-pulse"></i></div>
<!-- End Loader -->
 
 <script>
  $('#pquantityte').change(function (e) {
        var quantity = $(this).val();
        if (!is_numeric(quantity)){
            var get_value = 1;
            $('#pquantityte').val('1');
            bootbox.alert("Unexpected value provided!");
        }
    });

  $(document).ready(function() {
    localStorage.clear();
    localStorage.removeItem('toitems');
    block_view('hide','#product_list');
    block_view('show','#search_product');

} );


$(document).on('ifChecked', '.checkth, .checkft', function(event) {
    $('.checkth, .checkft').iCheck('check');
    $('.multi-select').each(function() {
        boxdisabled('FALSE','.allcheck');
    });
   
     
});
$(document).on('ifUnchecked', '.checkth, .checkft', function(event) {
    $('.checkth, .checkft').iCheck('uncheck');
    $('.multi-select').each(function() {
       
         boxdisabled('TRUE','.allcheck');
    });
   
});

$(document).on('ifChecked', '.multi-select', function(event) {
    myfunction($(this).attr('value'));
});

$(document).on('ifUnchecked', '.multi-select', function(event) {
    myfunction($(this).attr('value'));
});
 </script>


<!--  Barcode Scan using system camera -->
            <!-- Modal -->
            <div class="modal fade" id="scan_barcode_camera" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document" >
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Scan Barcode</h5>
                    
                  </div>
                  <div class="modal-body" style="height: 72%;">
                     <main class="wrapper" style="padding-top:2em">

                            <section class="container" id="demo-content">




                              <div>
                                <video id="video" width="100%" height="90%" style="border: 1px solid gray"></video>
                              </div>

                              <div id="sourceSelectPanel" style="display:none">
                                <label for="sourceSelect" style="display:none">Change video source:</label>
                                <select id="sourceSelect" style="max-width:400px; display:none" >
                                </select>
                              </div>

                <!--              <label>Result:</label>
                              <pre><code id="result"></code></pre>-->
                            </section>

                          </main>
                      
                    <!--<div id="barcodeScanner">
                        <span id='loading-status' style='font-size:x-large'>Loading Library...</span>
                    </div>

                    <div class="cameralist" style="display:none">
                        <label for="videoSource">Video source: </label>
                        <select id="videoSource"></select>
                    </div>

                        <div id="videoview">
                            <div class="dce-video-container" id="videoContainer"></div>
                            <canvas id="overlay"></canvas>
                        </div> -->                             
                  </div>
                  <div class="modal-footer">
                    <button type="button" id="closecamera" class="btn btn-danger" data-dismiss="modal">Close</button>
                    <!--<button type="button" class="btn btn-primary">Save changes</button>-->
                  </div>
                </div>
              </div>
            </div>
           <script  src="<?= $assets ?>js/barcodezxing/index.js"></script>
             <script  src="<?= $assets ?>js/barcodezxing/script.js"></script>
            
            <script>
                   
                    window.addEventListener('load', function () {
                    let selectedDeviceId;
                    var hints = new Map();
                    hints.set(ZXing.DecodeHintType.ASSUME_GS1, true)
                    hints.set(ZXing.DecodeHintType.TRY_HARDER, true)
                    const codeReader = new ZXing.BrowserMultiFormatReader(hints)
                    console.log('ZXing code reader initialized')
                    codeReader.getVideoInputDevices()
                      .then((videoInputDevices) => {
                      const sourceSelect = document.getElementById('sourceSelect')
                      selectedDeviceId = videoInputDevices[0].deviceId
                      if (videoInputDevices.length >= 1) {
                        videoInputDevices.forEach((element) => {
                          const sourceOption = document.createElement('option')
                          sourceOption.text = element.label
                          sourceOption.value = element.deviceId
                          sourceSelect.appendChild(sourceOption)
                        })

                        sourceSelect.onchange = () => {
                          selectedDeviceId = sourceSelect.value;
                        };

                        const sourceSelectPanel = document.getElementById('sourceSelectPanel')
                        sourceSelectPanel.style.display = 'block'
                      }

                      //document.getElementById('startButton').addEventListener('click', () => {
                         document.getElementById('scancamerabtn').addEventListener('click', () => {
                        codeReader.decodeFromVideoDevice(selectedDeviceId, 'video', (result, err) => {
                          if (result) {
                            console.log(result.getText())
                            
                             $('#add_item').val(result.getText());
                                $('#add_item').autocomplete('search', $('#add_item').val());
                                $('#closecamera').trigger('click');
                                 $('#scan_barcode_camera').modal('hide');
                                 setTimeout(function(){

                                        $('#scancamerabtn').trigger('click');
                                   }, 1000);
                            
                            
//                            document.getElementById('result').textContent = result.text
                          }
                          if (err && !(err instanceof ZXing.NotFoundException)) {
                            console.error(err)
                            document.getElementById('result').textContent = err
                          }
                        })
                        console.log(`Started continous decode from camera with id ${selectedDeviceId}`)
                      })

                      
//                    document.getElementById('resetButton').addEventListener('click', () => {
                     document.getElementById('closecamera').addEventListener('click', () => {
                        codeReader.reset()
                        document.getElementById('result').textContent = '';
                        console.log('Reset.')
                      })
                      
                      

                    })
                      .catch((err) => {
                      console.error(err)
                    })
                  })


            
           </script>             

           
             <!-- <script src="https://cdn.jsdelivr.net/npm/dynamsoft-javascript-barcode@9.0.0/dist/dbr.js"></script> -->
          
           <!-- <script type="text/javascript" src="<?= $assets ?>js/barcode/overlay.js"></script> -->
         <script>
       /* // Make sure to set the key before you call any other APIs under Dynamsoft.DBR
        // You can register for a free 30-day trial here: https://www.dynamsoft.com/customer/license/trialLicense?product=dbr&deploymenttype=browser.
        Dynamsoft.DBR.BarcodeReader.license = "DLS2eyJoYW5kc2hha2VDb2RlIjoiMjAwMDAxLTE2NDk4Mjk3OTI2MzUiLCJvcmdhbml6YXRpb25JRCI6IjIwMDAwMSIsInNlc3Npb25QYXNzd29yZCI6IndTcGR6Vm05WDJrcEQ5YUoifQ==";
        var videoSelect = document.querySelector('#videoSource');
        var cameraInfo = {};
        var scanner = null;
        initOverlay(document.getElementById('overlay'));
        async function openCamera() {
            clearOverlay();
            let deviceId = videoSelect.value;
            if (scanner) {
                await scanner.setCurrentCamera(cameraInfo[deviceId]);
            }
        }

       async function closeCamera() {
            clearOverlay();
//            let deviceId = videoSelect.value;
//            if (scanner) {
//                await scanner.stop();
//            }
        }
        videoSelect.onchange = openCamera;
    
       $('#scancamerabtn').click(function(){
           Dynamsoft.DBR.BarcodeScanner.loadWasm();
           initBarcodeScanner();
       });


        $('#closecamera').click(function(){
           closeCamera();
        });
        
        

//        window.onload = async function () {
//            try {
//                await Dynamsoft.DBR.BarcodeScanner.loadWasm();
////                await initBarcodeScanner();
//            } catch (ex) {
//                alert(ex.message);
//                throw ex;
//            }
//        };

        function updateResolution() {
            if (scanner) {
                let resolution = scanner.getResolution();
                updateOverlay(resolution[0], resolution[1]);
            }
        }
        
        function listCameras(deviceInfos) {
            for (var i = 0; i < deviceInfos.length; ++i) {
                var deviceInfo = deviceInfos[i];
                var option = document.createElement('option');
                option.value = deviceInfo.deviceId;
                option.text = deviceInfo.label;
                cameraInfo[deviceInfo.deviceId] = deviceInfo;
                videoSelect.appendChild(option);
            }
        }

        async function initBarcodeScanner() {
            scanner = await Dynamsoft.DBR.BarcodeScanner.createInstance();
            await scanner.updateRuntimeSettings("speed");
            await scanner.setUIElement(document.getElementById('videoContainer'));

            let cameras = await scanner.getAllCameras();
            listCameras(cameras);
            await openCamera();
            scanner.onFrameRead = results => {
                clearOverlay();

                let txts = [];
                try {
                    let localization;
                    if (results.length > 0) {
                        for (var i = 0; i < results.length; ++i) {
                            txts.push(results[i].barcodeText);
                            localization = results[i].localizationResult;
//                            drawOverlay(localization, results[i].barcodeText);
                        }
                        getBarcodeValue(txts.join(', '));
//                        alert(txts.join(', '));
//                         document.getElementById('result').innerHTML = txts.join(', ');
                    }
                    else {
//                        document.getElementById('result').innerHTML = "No barcode found";
                    }

                } catch (e) {
                    alert(e);
                }
            };
            scanner.onUnduplicatedRead = (txt, result) => { };
            document.getElementById('loading-status').hidden = true;
            scanner.onPlayed = function() {
                updateResolution();
            }
            await scanner.show();
            
        }
        
        
        function getBarcodeValue(pass){
            console.log("Barcode : "+ pass);
             $('#add_item').val(pass);
             $('#add_item').autocomplete('search', $('#add_item').val());
             $('#closecamera').trigger('click');
              $('#scan_barcode_camera').modal('hide');
              setTimeout(function(){
                 
                     $('#scancamerabtn').trigger('click');
                }, 700);
        }
        
        $('#closecamera').click(function(){
             $('#scan_barcode_camera').modal('hide');
        }) */
        
    </script>
           
        <!-- End Barcode Scan Using Camera -->
<script>
    var adminData = <?php echo json_encode($UsersDatas); ?>;
    var product_remove = <?php echo json_encode($GP['product_remove']); ?>;

</script>
<!-- Modal Variant -->

<div class="modal  modalvarient" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" onclick="modalClose('modalvarient')" data-dismiss="modal"
                    aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Modal title</h4>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button id="submitBtn" class="btn btn-primary">Submit</button>
                <button type="button" onclick="modalClose('modalvarient')" class="btn btn-default"
                    data-toggle="modal">Close</button>
                <!--button type="button" class="btn btn-primary" onclick="addProductToVarientProduct('modalvarient')">Save changes</button -->
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<!-- End Modal Variant -->

<script>
/** Modal Variant **/
function product_option_model_call(product) {
    var ColorOption='';
		$.each(product.options_color, function (index, element) {
			ColorOption = element.name;
		});
    var product_options =
        '<table class="table table-striped table-border"><thead><tr><th>Variant Name</th><th>Quantity</th><th>Net Cost</th><th>Subtotal (INR)</th></tr></thead><tbody>';
        var optionsArr = [];
        if (product.options) { optionsArr = Object.keys(product.options).map(function(k){ return product.options[k]; }); }
        optionsArr.sort(function(a, b){
            var am = (a.manage_variant_pk && parseInt(a.manage_variant_pk)) ? parseInt(a.manage_variant_pk) : 1000000000;
            var bm = (b.manage_variant_pk && parseInt(b.manage_variant_pk)) ? parseInt(b.manage_variant_pk) : 1000000000;
            if (am !== bm) { return am - bm; }
            var an = (a.name || '').toString();
            var bn = (b.name || '').toString();
            var ap = an.split('/').map(function(p){ var v = parseFloat(p); return isNaN(v)? Number.MAX_SAFE_INTEGER : v; });
            var bp = bn.split('/').map(function(p){ var v = parseFloat(p); return isNaN(v)? Number.MAX_SAFE_INTEGER : v; });
            var len = Math.min(ap.length, bp.length);
            for (var i=0;i<len;i++){ if (ap[i]!==bp[i]) return ap[i]-bp[i]; }
            return an.localeCompare(bn);
        });
        $.each(optionsArr, function(index, element) {

            var cost = element.cost;
            var formattedCost = parseFloat(cost).toFixed(2);
            var unitcost =  getUnitCost();
            var netCost =  CalculateCost(product, unitcost,product);
            var variantRow;
            if (element.name.toLowerCase() == 'note') {
                variantRow = '<tr><td colspan="2" class="text-center">' +
                    '<button onclick="addProductToVarientProduct(\'' + element.id + '\',\'' + element.name +
                    '\')">' +
                    '<i class="fa fa-pencil" id="addIcon" style="font-size: 1.2em;"></i> Note</button>' +
                    '</td></tr>';
            } else {
                variantRow = '<tr>' +
                    '<td class="w-25">' + element.name + '</td>' +
                    '<td class="w25-center"><input type="number" min="0" value="0" ' +'class="form-control input-sm quantity-input quantity_input width-setting" data-variant-id="' + element.id + '" data-netcost="' + cost + '" data-initial-value="0" ></td>' +
                    '<td class="w25-right net-cost">' + '<input type="number" value="' + (formattedCost) + '" ' + 'class="form-control input-sm net-cost-input net_cost_input width-setting" ' + 'data-variant-id="' + element.id + '" ' + 'data-netcost="' + cost + '" ' + 'data-initial-value="0">' +'</td>' +
                    '<td class="w25-right"><input type="text" min="0" value="' + formatMoney(0) + '" class="form-control input-sm  subtotals width-setting" data-variant-id="' + element.id + '" id="subtotals"></td>' +
                    // '<td class="w25-right net-cost">' + formatMoney() + '</td>' +
                    '</tr>';
            }
            product_options += variantRow;
        });

    product_options += '</tbody></table>';
    product_options += "<input type='hidden' class='product_item_id' name='product_item_id' value='" + product.row
        .id + "' >";
    product_options += "<input type='hidden' class='product_term' name='product_term' value='" + product.row.code +
        "' >";
    var modalTitle = 'Name: ' + product.row.name;
    if (ColorOption) {
       modalTitle += '<br>Color: ' + ColorOption;
    }
    // Update modal content
    $('.modalvarient').find('.modal-title').html(modalTitle);
    $('.modalvarient').find('.modal-body').empty();
    $('.modalvarient').find('.modal-body').append(product_options);
    $('.modalvarient').show();
    return true;
}

function getUnitCost(rowNo) {
    return $('#unit_price_' + rowNo).val();
}
function CalculateCost(product, optionCost,product) {
    var productCost = product.row.cost;
    productCost = productCost == null ? 0 : productCost;
    optionCost = optionCost == null ? 0 : optionCost;
    var netCost = (parseFloat(optionCost) + parseFloat(productCost));
    return netCost;
}
$(document).on('change', '.quantity_input', function() {
    var quantity = parseFloat($(this).val());
    var variantId = $(this).data('variant-id');
    var netCosts = parseFloat($(this).closest('tr').find('.net-cost-input').val()); 
    var netCost = quantity * netCosts;  
    $(this).closest('tr').find('.subtotals').val(formatMoney(netCost));
    $(this).closest('tr').find('.net-cost').val(formatMoney(netCosts));
});

$(document).on('change', '.net-cost-input', function() {
    var quantity = parseFloat($(this).closest('tr').find('.quantity-input').val()); 
    var netCost = parseFloat($(this).val());
    var variantId = $(this).data('variant-id'); 
    var subtotal = quantity * netCost;
    $(this).closest('tr').find('.subtotals').val(formatMoney(subtotal));
  
});

$(document).on('change', '.subtotals', function() {
    var row = $(this).closest('tr');  
    var quantity = parseFloat(row.find('.quantity-input').val());  
    var subtotalValue = $(this).val(); 
    var subtotal = parseFloat(subtotalValue.replace(/[^0-9]/g, ''));  
    var netCost = parseFloat(subtotal) / (quantity);
    $(this).closest('tr').find('.net-cost-input').val(netCost.toFixed(2));
    $(this).closest('tr').find('.subtotals').val(formatMoney(subtotal.toFixed(2)));
});
$('#submitBtn').on('click', function() {

$('.quantity-input').each(function(index) {
    setTimeout(function() {
    var $this = $(this);
    var initialValue = $this.data('initial-value');
    var currentValue = $this.val();

    var netCost = $this.closest('tr').find('.net-cost').text();
    var updatedCost = netCost.replace(/[^0-9.-]+/g, "");
    var inputValue = $this.closest('tr').find('.subtotals').val();
    var subtotal = inputValue.replace(/[^0-9.-]+/g, "");
    var  unitcost = parseFloat(subtotal)/parseFloat(currentValue);
        unitcost = formatDecimal(unitcost);

    if (currentValue !== '0') {
        var variantId = $this.data('variant-id');
        var quantity = currentValue;
        addProductToVarientProduct(variantId, quantity,unitcost);
        $this.data('initial-value', currentValue);
    }
}.bind(this), index * 100);
});
$('.modalvarient').hide();
});

function addProductToVarientProduct(option_id, option_name,unitcost) {
    var Product_color = $('#Product_color').val();
    $('.color-form-group').removeClass('has-error')
    if (Product_color == '0') {
        $('.color-form-group').addClass('has-error')
        return false;
    }
    var note = '';
    if (option_name.toLowerCase() == 'note') {

        note = prompt("Please enter your note");
        if (note == null) {
            return false;
        }
    }

    var quantityInput = $('.modalvarient').find(`input[data-variant-id="${option_id}"]`);
    var quantity = quantityInput.length > 0 ? quantityInput.val() : 1; // Default to 1 if not found
    var itemId = $(".modalvarient").find('.product_item_id').attr("value")
    //var option_id = $(".modalvarient").find('.option_id').val();
    var term = $(".modalvarient").find('.product_term').val() + "<?php echo $this->Settings->barcode_separator; ?>" +
        option_id + "<?php echo $this->Settings->barcode_separator; ?>" + Product_color;

        wh = $('#from_warehouse').val();
        wh2 = $("#to_warehouse").val();

    $.ajax({
        type: "get",
        url: "<?= site_url('transfers/suggestions') ?>",
        data: {
            term: term,
            warehouse_id: wh,
            warehouse_2: wh2,
            option_id: option_id,
            Product_color: Product_color,
            option_note: note,
            quantity: quantity,
            subtotal: unitcost
        },
        dataType: "json",
        success: function(data) {

            if (data !== null) {
                add_transfer_item(data[0]);
                $('.modalvarient').hide();
            } else {
                bootbox.alert('<?= lang('no_match_found') ?>');
                $('.modalvarient').hide();
            }
        }
    });
}

function modalClose(modalClass) {
    $('.' + modalClass).hide();
}
/** End modal Variant **/
jQuery('.cmdprint').on('click', function() {
    jQuery('#submit_type').val('print');
});

$('#print_barcode').click(function() {

    $('#print_barcode').text('<?= lang('loading'); ?>').attr('disabled', true);
    document.getElementById('add-purchase-form').submit();
});
</script>

