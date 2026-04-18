<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
   ?>
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/nav'); ?>
<div class="pcoded-content">
	<div class="pcoded-inner-content">
		<div class="main-body">
			<div class="page-wrapper">
				<div class="page-body">
					<div class="row">
						<div class="col-xl-12 col-md-12">
							<div class="card update-card">
								<div class="card-block">
									<div class="row align-items-end">
										<div class="col-2">
											<h4 class="text-dark">Generate Mushak 4.3</h4>
										</div>
										<div class="col-6">
											<form class="form-inline" action="<?php echo base_url();?>report/musok43print" method="GET" name="musok43" id="musok43" target="_blank">
												<div class="form-group ">
													<div class="mb-2">
														<select  class="form-control select2" name="product" id="product" required >
															<option value=''> pleaes select item </option>
														</select>
													</div>
													<button type="submit" class="btn btn-primary mb-2">Generate</button>
												</div>
											</form>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $this->load->view('layouts/footer'); ?>