<?php
/** @var $advertisement ?\App\Model\Advertisement */
?>

    <div class="form-group">
        <label for="title">Title</label>
        <input type="text" id="title" name="advertisement[title]" value="<?= $advertisement ? $advertisement->getTitle() : '' ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="advertisement[description]" required><?= $advertisement ? $advertisement->getDescription() : '' ?></textarea>
    </div>

    <div class="form-group">
        <label for="url">URL</label>
        <input type="url" id="url" name="advertisement[url]" value="<?= $advertisement ? $advertisement->getUrl() : '' ?>" placeholder="https://example.com">
    </div>

    <div class="form-group">
        <label for="image_url">Image URL</label>
        <input type="url" id="image_url" name="advertisement[image_url]" value="<?= $advertisement ? $advertisement->getImageUrl() : '' ?>" placeholder="https://example.com/image.jpg">
    </div>

    <div class="form-group">
        <label for="active">Active</label>
        <input type="hidden" name="advertisement[active]" value="0">
        <input type="checkbox" id="active" name="advertisement[active]" value="1" <?= $advertisement && $advertisement->isActive() ? 'checked' : '' ?>>
    </div>

    <div class="form-group">
        <label></label>
        <input type="submit" value="Submit">
    </div>