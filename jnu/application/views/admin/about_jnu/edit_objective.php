<form method="post"
      action="<?= base_url('admin/about_jnu/update_objective'); ?>"
      enctype="multipart/form-data">

<input type="hidden" name="id" value="<?= $objective['id']; ?>">

<div class="modal-header">
    <h5 class="modal-title">Edit Objective</h5>
    <button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">

    <div class="form-group">
        <label>Photo</label><br>
        <?php if(!empty($objective['photo'])): ?>
            <img src="<?= base_url($objective['photo']); ?>" width="80" class="mb-2"><br>
        <?php endif; ?>
        <input type="file" name="photo" class="form-control">
    </div>

    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title"
               value="<?= $objective['title']; ?>"
               class="form-control" required>
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description"
                  class="form-control"
                  rows="3"><?= $objective['description']; ?></textarea>
    </div>

    <hr>

    <div class="form-group">
        <label>Title 1</label>
        <input type="text" name="title1"
               value="<?= $objective['title1']; ?>"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Content 1</label>
        <textarea name="content"
                  class="form-control"><?= $objective['content']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Title 2</label>
        <input type="text" name="title2"
               value="<?= $objective['title2']; ?>"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Content 2</label>
        <textarea name="content2"
                  class="form-control"><?= $objective['content2']; ?></textarea>
    </div>

    <hr>

    <div class="form-group">
        <label>Question 1</label>
        <input type="text" name="question"
               value="<?= $objective['question']; ?>"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 1</label>
        <textarea name="answer"
                  class="form-control"><?= $objective['answer']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Question 2</label>
        <input type="text" name="question2"
               value="<?= $objective['question2']; ?>"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 2</label>
        <textarea name="answer2"
                  class="form-control"><?= $objective['answer2']; ?></textarea>
    </div>

    <div class="form-group">
        <label>Question 3</label>
        <input type="text" name="question3"
               value="<?= $objective['question3']; ?>"
               class="form-control">
    </div>

    <div class="form-group">
        <label>Answer 3</label>
        <textarea name="answer3"
                  class="form-control"><?= $objective['answer3']; ?></textarea>
    </div>

</div>

<div class="modal-footer">
    <button type="submit" class="btn btn-primary">Update</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>

</form>
