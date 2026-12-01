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
              
              
               <form action="<?php echo base_url(); ?>AdminProject/editProjectSingleSubmit" method="post" enctype="multipart/form-data">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
              

                <div class="form-group">
                <input type="hidden" name="id" value="<?php echo (int) $data_project->id;?>" />
              
                  <label>Project Title </label>
                  <input type="text" class="form-control" value="<?php echo html_escape($data_project->title); ?>" name="title">
                </div>

                <div class="form-group">
                  <label>Category</label>
                  <select class="form-control" name="category">
                    <option value="Web Design"<?php echo ($data_project->category === 'Web Design') ? ' selected' : ''; ?>>Web Design</option>
                    <option value="Web Programming"<?php echo ($data_project->category === 'Web Programming') ? ' selected' : ''; ?>>Web Programming</option>
                    <option value="Fullstack"<?php echo ($data_project->category === 'Fullstack') ? ' selected' : ''; ?>>Fullstack</option>
                    <option value="SEO"<?php echo ($data_project->category === 'SEO') ? ' selected' : ''; ?>>SEO</option>
                  </select>
                </div>

                <div class="form-group">
                  <label>Project Author</label>
                  <input type="text" class="form-control" value="<?php echo html_escape($data_project->author); ?>" name="author">
                </div>


                <div class="form-group">
                  <label>Project Description</label>
                  <textarea class="form-control" name="description"><?php echo html_escape($data_project->description); ?></textarea>
                </div>
                
                <div class="form-group">
                  <label for="project_image">Project Image </label><br>
                  <img src="<?php echo base_url(); ?>images/projects/<?php echo rawurlencode($data_project->image); ?>" width="200" height="200"/><br>
                  <input type="file" name="gambar" id="project_image" accept="image/png,image/jpeg,image/gif">
                  <p class="text-muted">Leave empty to keep the current image.</p>
                  <p class="text-muted">Max Size: 3MB</p>
                </div>

                <div class="form-group">
                  <label>Link to Project</label>
                  <input type="text" class="form-control" value="<?php echo html_escape($data_project->link); ?>" name="link">
                </div>
                
                
                <button type="submit" class="btn btn-primary">Submit</button>

               </form>
              
              
            </fieldset> <br>
