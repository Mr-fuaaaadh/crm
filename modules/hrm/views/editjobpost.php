<?php echo form_open('hrm/actionjobposts'); ?>

<input type="checkbox" name="edit_post" id="edit_post">
<label for="edit_post">edit_post</label>
<input type="checkbox" name="delete_post" id="delete_post">
<label for="delete_post">Delete Post</label>

<input type="submit" value="Submit">

<?php echo form_close(); ?>
