 <?php if(!isset($data_project)){
      redirect(base_url() . "AdminProject");
  } ?>

  <div class="col-md-8">
              <h1 class="page-header text-primary"><i class="glyphicon    glyphicon-file"></i> Edit Projects</h1> 
              <hr>
            
            <ol class="breadcrumb">
              <li><a href="<?php echo base_url(); ?>adminMain">Dashboard</a></li>
              <li><a href="<?php echo base_url(); ?>adminProject">Projects</a></li>
              <li class="active">Edit Projects</li>

            </ol>

            <fieldset>
              <legend><h2>Form Edit Project</h2></legend>
              
              
               <form action="<?php echo base_url(); ?>AdminProject/editProjectSubmit" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <?php $i = 1; ?>
                <?php foreach ($data_project as $rows){ ?>
                <div class="form-group">
                <input type="hidden" name="id[]" value="<?php echo (int) $rows->id;?>" />
              
                  <label>Project Title <?php echo $i; ?></label>
                  <input type="text" class="form-control" value="<?php echo html_escape($rows->title); ?>" name="title[]">
                </div>

                <div class="form-group">
                  <label>Category</label>
                  <select class="form-control" name="category[]">
                    <option value="Web Design"<?php echo ($rows->category === 'Web Design') ? ' selected' : ''; ?>>Web Design</option>
                    <option value="Web Programming"<?php echo ($rows->category === 'Web Programming') ? ' selected' : ''; ?>>Web Programming</option>
                    <option value="Fullstack"<?php echo ($rows->category === 'Fullstack') ? ' selected' : ''; ?>>Fullstack</option>
                    <option value="SEO"<?php echo ($rows->category === 'SEO') ? ' selected' : ''; ?>>SEO</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Project Author</label>
                  <input type="text" class="form-control" value="<?php echo html_escape($rows->author); ?>" name="author[]">
                </div>


                <div class="form-group">
                  <label>Project Description</label>
                  <textarea class="form-control" name="description[]"><?php echo html_escape($rows->description); ?></textarea>
                </div>
                
                <div class="form-group">
                  <label>Project Image </label>
                  <input type="file" name="gambar[]" accept="image/png,image/jpeg,image/gif">
                  <p class="text-muted">Leave empty to keep the current image.</p>
                  <p class="text-muted">Max Size: 3MB</p>
                </div>

                <div class="form-group">
                  <label>Link to Project</label>
                  <input type="text" class="form-control" value="<?php echo html_escape($rows->link); ?>" name="link[]">
                </div>
                
                <?php $i++; ?>
                 <?php } ?>
                <button type="submit" class="btn btn-primary">Submit</button>

               </form>
              
              
            </fieldset> <br>
