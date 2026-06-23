<form method="post"
      action="<?= base_url('admin/about_jnu/add_objective'); ?>"
      enctype="multipart/form-data">

<div class="modal-header">
    <h5 class="modal-title">Add Objective</h5>
    <button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

    <div class="form-group">
        <label>Photo</label>
        <input type="file" name="photo" class="form-control">
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
    </div>

    <hr>

    <div class="form-group">
        <label>Title 1</label>
        <input type="text" name="title1" class="form-control">
    </div>

    <div class="form-group">
        <label>Content 1</label>
        <textarea name="content" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label>Title 2</label>
        <input type="text" name="title2" class="form-control">
    </div>

    <div class="form-group">
        <label>Content 2</label>
        <textarea name="content2" class="form-control"></textarea>
    </div>

    <hr>

    <div class="form-group">
        <label>Question 1</label>
        <input type="text" name="question" class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 1</label>
        <textarea name="answer" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label>Question 2</label>
        <input type="text" name="question2" class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 2</label>
        <textarea name="answer2" class="form-control"></textarea>
    </div>

    <div class="form-group">
        <label>Question 3</label>
        <input type="text" name="question3" class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 3</label>
        <textarea name="answer3" class="form-control"></textarea>
    </div>

</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-success">Save</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>

</form>
