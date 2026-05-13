<style type="text/css">
	.pyae-ai-chat-widget{
		bottom:88px;
		color:#111827;
		font-family:'Plus Jakarta Sans', Arial, sans-serif;
		position:fixed;
		right:18px;
		z-index:1055;
	}
	.pyae-ai-chat-panel{
		background:
			linear-gradient(145deg,rgba(255,255,255,.72),rgba(226,232,240,.48)),
			rgba(255,255,255,.52);
		border:1px solid rgba(255,255,255,.78);
		border-radius:22px;
		box-shadow:0 26px 70px rgba(15,23,42,.22), inset 0 1px 0 rgba(255,255,255,.92);
		display:none;
		flex-direction:column;
		height:440px;
		overflow:hidden;
		position:absolute;
		right:0;
		bottom:76px;
		width:340px;
		-webkit-backdrop-filter:blur(22px) saturate(150%);
		backdrop-filter:blur(22px) saturate(150%);
	}
	.pyae-ai-chat-widget.open .pyae-ai-chat-panel{
		display:flex;
		animation:pyaeAiChatRise .22s ease both;
	}
	@keyframes pyaeAiChatRise{
		from{
			opacity:0;
			transform:translateY(10px) scale(.97);
		}
		to{
			opacity:1;
			transform:translateY(0) scale(1);
		}
	}
	.pyae-ai-chat-head{
		align-items:center;
		background:linear-gradient(135deg,rgba(248,250,252,.86),rgba(226,232,240,.62));
		border-bottom:1px solid rgba(148,163,184,.28);
		display:flex;
		gap:12px;
		justify-content:space-between;
		padding:14px;
	}
	.pyae-ai-chat-title{
		align-items:center;
		display:flex;
		gap:10px;
		min-width:0;
	}
	.pyae-ai-chat-orb{
		align-items:center;
		background:#111827;
		border-radius:16px;
		box-shadow:0 10px 24px rgba(15,23,42,.22);
		color:#fff;
		display:flex;
		flex:0 0 42px;
		height:42px;
		justify-content:center;
		width:42px;
	}
	.pyae-ai-chat-title strong{
		color:#111827;
		display:block;
		font-size:16px;
		font-weight:900;
		line-height:1.1;
	}
	.pyae-ai-chat-title small{
		color:#64748b;
		display:block;
		font-size:11px;
		font-weight:800;
		margin-top:3px;
	}
	.pyae-ai-chat-close{
		align-items:center;
		background:rgba(255,255,255,.64);
		border:1px solid rgba(148,163,184,.34);
		border-radius:12px;
		color:#111827;
		cursor:pointer;
		display:flex;
		height:36px;
		justify-content:center;
		width:36px;
	}
	.pyae-ai-chat-messages{
		display:flex;
		flex:1;
		flex-direction:column;
		gap:10px;
		overflow-y:auto;
		padding:14px;
	}
	.pyae-ai-chat-messages::-webkit-scrollbar{
		width:6px;
	}
	.pyae-ai-chat-messages::-webkit-scrollbar-thumb{
		background:rgba(100,116,139,.34);
		border-radius:99px;
	}
	.pyae-ai-bubble{
		border-radius:16px;
		font-size:14px;
		font-weight:700;
		line-height:1.45;
		max-width:86%;
		padding:10px 12px;
		white-space:pre-wrap;
		word-break:break-word;
	}
	.pyae-ai-bubble.bot{
		align-self:flex-start;
		background:rgba(255,255,255,.72);
		border:1px solid rgba(255,255,255,.78);
		color:#334155;
	}
	.pyae-ai-bubble.user{
		align-self:flex-end;
		background:#111827;
		box-shadow:0 10px 22px rgba(15,23,42,.16);
		color:#fff;
	}
	.pyae-ai-chat-foot{
		align-items:center;
		background:rgba(248,250,252,.54);
		border-top:1px solid rgba(148,163,184,.28);
		display:flex;
		gap:10px;
		padding:12px;
	}
	.pyae-ai-chat-input{
		background:rgba(255,255,255,.76);
		border:1px solid rgba(148,163,184,.38);
		border-radius:16px;
		color:#111827;
		flex:1;
		font-size:14px;
		font-weight:700;
		min-height:44px;
		outline:none;
		padding:0 14px;
	}
	.pyae-ai-chat-input:focus{
		border-color:rgba(17,24,39,.42);
		box-shadow:0 0 0 4px rgba(148,163,184,.16);
	}
	.pyae-ai-chat-send,
	.pyae-ai-chat-toggle{
		align-items:center;
		background:#111827;
		border:1px solid rgba(255,255,255,.38);
		border-radius:16px;
		box-shadow:0 18px 36px rgba(15,23,42,.24);
		color:#fff;
		cursor:pointer;
		display:flex;
		justify-content:center;
		transition:transform .18s ease, box-shadow .18s ease;
	}
	.pyae-ai-chat-send{
		flex:0 0 44px;
		height:44px;
		width:44px;
	}
	.pyae-ai-chat-toggle{
		height:62px;
		margin-left:auto;
		position:relative;
		width:62px;
	}
	.pyae-ai-chat-toggle:before{
		background:rgba(255,255,255,.18);
		border-radius:20px;
		content:"";
		inset:8px 10px auto 10px;
		height:14px;
		position:absolute;
	}
	.pyae-ai-chat-toggle:hover,
	.pyae-ai-chat-send:hover{
		box-shadow:0 22px 46px rgba(15,23,42,.3);
		transform:translateY(-2px);
	}
	.pyae-ai-chat-send:disabled{
		cursor:not-allowed;
		opacity:.6;
		transform:none;
	}
	.pyae-ai-chat-status{
		color:#64748b;
		font-size:12px;
		font-weight:800;
		padding:0 14px 10px;
		text-align:center;
	}
	@media (max-width:575px){
		.pyae-ai-chat-widget{
			bottom:76px;
			right:12px;
		}
		.pyae-ai-chat-panel{
			bottom:72px;
			height:420px;
			max-width:calc(100vw - 24px);
			width:calc(100vw - 24px);
		}
		.pyae-ai-chat-toggle{
			height:56px;
			width:56px;
		}
	}
</style>

<div class="pyae-ai-chat-widget" id="pyae-ai-chat-widget">
	<div class="pyae-ai-chat-panel" aria-live="polite">
		<div class="pyae-ai-chat-head">
			<div class="pyae-ai-chat-title">
				<span class="pyae-ai-chat-orb"><i class="fas fa-robot"></i></span>
				<span>
					<strong>Cryofrost AI</strong>
					<small>Ask anything quick</small>
				</span>
			</div>
			<button class="pyae-ai-chat-close" type="button" aria-label="Close AI chat">
				<i class="fas fa-times"></i>
			</button>
		</div>
		<div class="pyae-ai-chat-messages">
			<div class="pyae-ai-bubble bot">Hi, I am your AI helper. What do you want to ask?</div>
		</div>
		<div class="pyae-ai-chat-status"></div>
		<form class="pyae-ai-chat-foot">
			<input class="pyae-ai-chat-input" type="text" placeholder="Message AI..." autocomplete="off">
			<button class="pyae-ai-chat-send" type="submit" aria-label="Send AI message">
				<i class="fas fa-paper-plane"></i>
			</button>
		</form>
	</div>
	<button class="pyae-ai-chat-toggle" type="button" aria-label="Open AI chat">
		<i class="fas fa-robot"></i>
	</button>
</div>

<script>
(function(){
	var widget = document.getElementById('pyae-ai-chat-widget');
	if (!widget) {
		return;
	}

	var toggle = widget.querySelector('.pyae-ai-chat-toggle');
	var close = widget.querySelector('.pyae-ai-chat-close');
	var form = widget.querySelector('.pyae-ai-chat-foot');
	var input = widget.querySelector('.pyae-ai-chat-input');
	var send = widget.querySelector('.pyae-ai-chat-send');
	var messages = widget.querySelector('.pyae-ai-chat-messages');
	var status = widget.querySelector('.pyae-ai-chat-status');

	function setStatus(text) {
		status.textContent = text || '';
	}

	function addBubble(text, type) {
		var bubble = document.createElement('div');
		bubble.className = 'pyae-ai-bubble ' + type;
		bubble.textContent = text;
		messages.appendChild(bubble);
		messages.scrollTop = messages.scrollHeight;
	}

	function setOpen(open) {
		if (open) {
			widget.classList.add('open');
			setTimeout(function(){ input.focus(); }, 80);
		} else {
			widget.classList.remove('open');
		}
	}

	toggle.addEventListener('click', function(){
		setOpen(!widget.classList.contains('open'));
	});

	close.addEventListener('click', function(){
		setOpen(false);
	});

	form.addEventListener('submit', function(event){
		event.preventDefault();
		var text = input.value.trim();
		if (text === '') {
			input.focus();
			return;
		}

		addBubble(text, 'user');
		input.value = '';
		send.disabled = true;
		setStatus('AI is typing...');

		var formData = new FormData();
		formData.append('message', text);

		fetch('assist.php', {
			method: 'POST',
			body: formData,
			credentials: 'same-origin'
		})
			.then(function(response){
				return response.text().then(function(text){
					var data = null;
					try {
						data = JSON.parse(text);
					} catch (error) {
						data = {
							success: false,
							error: 'AI endpoint returned HTTP ' + response.status + '. Please check assist.php on hosting.'
						};
					}

					if (!response.ok && data && !data.error) {
						data.error = 'AI endpoint returned HTTP ' + response.status + '.';
					}

					return data;
				});
			})
			.then(function(result){
				if (result && result.success && result.reply) {
					addBubble(result.reply, 'bot');
					setStatus('');
					return;
				}
				addBubble((result && result.error) ? result.error : 'AI could not reply right now.', 'bot');
				setStatus('');
			})
			.catch(function(){
				addBubble('Could not reach assist.php. Check that the file is uploaded beside home.php.', 'bot');
				setStatus('');
			})
			.finally(function(){
				send.disabled = false;
				input.focus();
			});
	});
})();
</script>
