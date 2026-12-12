// Films, discussions and community, and the page of a title.

const token = document.querySelector('meta[name="csrf-token"]').content;

async function send(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': token, Accept: 'application/json', 'Content-Type': 'application/json' },
        body: JSON.stringify(data),
    });
    const body = await response.json().catch(() => ({}));
    if (!response.ok) throw new Error(body.message || 'That did not work. Try again.');

    return body;
}

// The open section is part of the address (#discussions), so it survives a reload,
// the back button and a shared link.
const views = document.querySelector('[data-views]');
if (views) {
    const names = [...views.querySelectorAll('a')].map((link) => link.hash.slice(1));
    const show = () => {
        const name = names.includes(window.location.hash.slice(1)) ? window.location.hash.slice(1) : names[0];
        document.querySelectorAll('[data-view]').forEach((view) => { view.hidden = view.dataset.view !== name; });
        views.querySelectorAll('a').forEach((link) => {
            if (link.hash === `#${name}`) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
    };
    window.addEventListener('hashchange', show);
    show();
}

// Like and dislike without leaving the page.
document.querySelectorAll('[data-reactions]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const buttons = [...form.querySelectorAll('button')];
        buttons.forEach((button) => { button.disabled = true; });

        try {
            const result = await send(form.action, { reaction: event.submitter.value });
            buttons.forEach((button) => {
                button.setAttribute('aria-pressed', String(result.mine === button.value));
                button.querySelector('[data-count]').textContent = result[`${button.value}s`];
            });
        } catch (error) {
            window.alert(error.message);
        } finally {
            buttons.forEach((button) => { button.disabled = false; });
        }
    });
});

// Choosing a star saves it. Keyboard users move through the stars first and press the button.
const rating = document.querySelector('[data-rating]');
if (rating) {
    rating.querySelectorAll('label').forEach((label) => {
        label.addEventListener('click', () => setTimeout(() => rating.requestSubmit()));
    });
}

// Reading and answering a discussion.
const dialog = document.getElementById('discussionDialog');
if (dialog) {
    const find = (name) => dialog.querySelector(`[data-${name}]`);
    const form = dialog.querySelector('form');
    let opener = null;

    const button = (text, className, run) => {
        const element = document.createElement('button');
        element.type = 'button';
        element.className = `btn ${className}`;
        element.textContent = text;
        element.addEventListener('click', () => run(element));
        return element;
    };

    const draw = (comments) => {
        find('heading').textContent = comments.length === 1 ? '1 comment' : `${comments.length} comments`;
        opener.querySelector('[data-comment-count]').textContent = comments.length;
        opener.querySelector('[data-comment-word]').textContent = comments.length === 1 ? 'comment' : 'comments';

        find('list').replaceChildren(...comments.map((comment) => {
            const item = document.createElement('li');
            const text = document.createElement('div');
            const small = document.createElement('small');
            // textContent, because members write this and it must never run as code.
            text.textContent = comment.comment;
            small.textContent = [comment.author, comment.when].filter(Boolean).join(', ');
            text.append(small);
            item.append(text, comment.mine
                ? button('Delete', 'btn-danger', async () => {
                    if (window.confirm('Delete your comment?')) attempt(async () => draw((await send(`${dialog.dataset.delete}/${comment.id}`, {})).comments));
                })
                : button('Report', 'btn-danger', (element) => attempt(async () => {
                    await send(dialog.dataset.report, { comment_id: comment.id });
                    element.textContent = 'Reported';
                    element.disabled = true;
                })));
            return item;
        }));
    };

    const attempt = async (work) => {
        find('error').hidden = true;
        try {
            await work();
        } catch (error) {
            find('error').textContent = error.message;
            find('error').hidden = false;
        }
    };

    document.querySelectorAll('[data-open-discussion]').forEach((link) => {
        link.addEventListener('click', () => {
            opener = link;
            dialog.querySelector('.modal-title').textContent = link.dataset.title;
            find('text').textContent = link.dataset.text;
            find('heading').textContent = 'Comments';
            find('list').replaceChildren();
            form.reset();
            window.bootstrap.Modal.getOrCreateInstance(dialog).show();
            attempt(async () => draw((await send(dialog.dataset.comments, { discussion_id: link.dataset.openDiscussion })).data));
        });
    });

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        attempt(async () => {
            const result = await send(dialog.dataset.add, { discussion_id: opener.dataset.openDiscussion, comment: form.elements.comment.value });
            draw(result.comments);
            form.reset();
        });
    });
}
