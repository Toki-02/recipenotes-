<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recipe Note Taker</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">
    <h1>🏵️Recipe Notes</h1>
    <p>Your adorable recipe corner where ingredients, inspiration, and creativity blend in the sweetest way. </p>
    <div class="eme-divider"></div>
    
    <!-- Eto yung Main Form -->
    <form action="save.php" method="POST" class="form-box">
        <div class="title-row">
        <input type="text" name="title" style ="font-family: 'monaco', monospace" placeholder="Recipe Title" required>
        </div>

        <div class="flex-row">
            <textarea name="ingredients"style ="font-family: 'monaco', monospace" placeholder="Ingredients (list each item on a new line)" required></textarea>
            <textarea name="process" style ="font-family: 'monaco', monospace" placeholder="Process / Instructions" required></textarea>
        </div>

        <button type="submit" class="btn-save">Save Recipe</button>
    </form>
    
       <h2>Saved Recipe:</h2>

    <div class="cards">
        <?php
        $result = $conn->query("SELECT * FROM recipes ORDER BY id DESC");
        while ($row = $result->fetch_assoc()):
        ?>
            <div class="card">
                <!--Container ng title, ingredients and process/instructions sa SAVED RECIPE-->
                <h3><?= htmlspecialchars($row['title']) ?></h3>
            <div class="divider"></div>
            
                <div class="details">
                    <div class="box">
                        <h4>INGREDIENTS</h4>
                        <ul>
                        <?php 
                            foreach(explode("\n", $row['ingredients']) as $ing){
                                echo "<li>" . htmlspecialchars($ing) . "</li>";
                            }
                        ?>
                        </ul>
                    </div>

                    <div class="box">
                        <h4>PROCESS</h4>
                        <ol>
                        <?php 
                               $steps = explode("\n", $row['process']);
                               $count = 1;
                               foreach($steps as $step){
                                   echo "<li><strong>Step $count:</strong> " . htmlspecialchars($step) . "</li>";
                               $count++;
                            }
                        ?>
                        </ol>
                    </div>
                </div>
            <div class="divider"></div>
                <div class="actions">
                    <button class="editBtn" 
                        data-id="<?= $row['id'] ?>"
                        data-title="<?= htmlspecialchars($row['title']) ?>"
                        data-ingredients="<?= htmlspecialchars($row['ingredients']) ?>"
                        data-process="<?= htmlspecialchars($row['process']) ?>"
                    >Edit</button>

                    <button class="deleteBtn" 
                        data-id="<?= $row['id'] ?>"
                        data-title="<?= htmlspecialchars($row['title']) ?>"
                    >Delete</button>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
  <div class="modal-content">
    <h2>Edit Recipe</h2>

    <form action="update.php" method="POST">
        <input type="hidden" id="edit_id" name="id">
 
        <!--Eto yung container ng title, ingredients nd process/instructions sa EDIT RECIPE-->
        <label>Recipe Title</label>
        <input type="text" id="edit_title" name="title" required>
 
        <div class="edit-flexrow">
            <div>
                <label>Ingredients</label>
                <textarea id="edit_ingredients"  name="ingredients" required></textarea>
            </div>
            <div>
                <label>Process / Instructions</label>
                <textarea id="edit_process" name="process" required></textarea>
            </div>
        </div>

      <div class="modal-actions">
        <button type="button" onclick="closeEdit()" class="btn-cancel">Cancel</button>
        <button type="submit" class="modalbtn-save">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- DELETE MODAL -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3>Confirm Deletion</h3>
    <h4 id="deleteMsg"></h4>

    <form action="delete.php" method="POST">
        <input type="hidden" id="delete_id" name="id">

        <div class="modal-actions">
            <button type="button" onclick="closeDelete()" class="btn-cancel">Cancel</button>
            <button type="submit" class="btn-delete">Delete</button>
        </div>
    </form>
  </div>
</div>

<script src="script.js"></script>

</body>
</html>
