		</main>
	</div>
	<dialog class="dialog dialog--confirm" id="confirm-dialog" aria-labelledby="confirm-title" aria-describedby="confirm-text">
		<form method="dialog" class="dialog__inner">
			<span class="dialog__badge"><?php echo icon('trash'); ?></span>
			<h2 class="dialog__title" id="confirm-title">Are you sure?</h2>
			<p class="muted" id="confirm-text" data-confirm-text>This cannot be undone.</p>
			<div class="dialog__actions">
				<button class="btn" value="cancel">Cancel</button>
				<button class="btn btn--danger" value="confirm"><?php echo icon('trash'); ?> Yes, delete</button>
			</div>
		</form>
	</dialog>
	<script src="<?php echo asset_url('js/admin.js'); ?>" defer></script>
</body>
</html>
