// jQuery client for the REST API.
// Text from the API is always added with .text(), never as HTML.
$(function () {
    const API = $('.feed').data('api');
    const BASE = $('.feed').data('base');
    const state = { page: 1, category: '', q: '' };
    let token = sessionStorage.getItem('token');
    let request = null;
    let timer = null;

    function errorText(xhr) {
        const messages = xhr.responseJSON && xhr.responseJSON.messages;
        return messages ? Object.values(messages).join(' ') : 'Could not reach the server.';
    }

    function loadArticles(reset) {
        if (reset) {
            state.page = 1;
            $('#feed-list').empty();
        }
        $('#feed-status').text('Loading...');
        $('#feed-more').addClass('d-none');
        if (request) request.abort();

        request = $.getJSON(API + '/articles', state)
            .done(function (res) {
                res.data.forEach(addCard);
                $('#feed-status').text(res.meta.total ? '' : 'No articles found.');
                $('#feed-more').toggleClass('d-none', res.meta.page >= res.meta.pages);
            })
            .fail(function (xhr, status) {
                if (status !== 'abort') $('#feed-status').text(errorText(xhr));
            });
    }

    function addCard(a) {
        const card = $('<article class="feed-card">').data('slug', a.slug);
        $('<img>', { src: BASE + a.image, alt: '' }).appendTo(card);
        $('<h2 class="h5">').text(a.title).appendTo(card);
        $('<p>').text(a.excerpt).appendTo(card);
        $('<button type="button" class="btn btn-sm btn-outline-dark read-more">').text('Read more').appendTo(card);
        $('<div class="feed-full d-none">').appendTo(card);
        $('#feed-list').append(card);
    }

    // Event delegation: cards are added after the page has loaded.
    $('#feed-list').on('click', '.read-more', function () {
        const button = $(this);
        const card = button.closest('.feed-card');
        const full = card.find('.feed-full');

        full.toggleClass('d-none');
        button.text(full.hasClass('d-none') ? 'Read more' : 'Show less');
        if (!full.is(':empty')) return;

        full.text('Loading...');
        const url = API + '/articles/' + encodeURIComponent(card.data('slug'));
        $.when($.getJSON(url), $.getJSON(url + '/comments'))
            .done(function (article, comments) {
                full.empty();
                $('<p class="feed-body">').text(article[0].data.body).appendTo(full);
                $('<h3 class="h6">').text('Comments').appendTo(full);
                if (!comments[0].data.length) $('<p class="text-muted">').text('No comments yet.').appendTo(full);
                comments[0].data.forEach(function (c) {
                    $('<p>').text(c.author + ': ' + c.comment).appendTo(full);
                });
                const form = $('<form class="comment-form">').appendTo(full);
                $('<textarea class="form-control mb-2" rows="2" maxlength="1000" aria-label="Your comment">').appendTo(form);
                $('<button class="btn btn-sm btn-dark" type="submit">').text('Post comment').appendTo(form);
                $('<p class="small" role="status">').appendTo(form);
            })
            .fail(function (xhr) {
                full.empty().text(errorText(xhr));
            });
    });

    $('#feed-list').on('submit', '.comment-form', function (event) {
        event.preventDefault();
        const form = $(this);
        const slug = form.closest('.feed-card').data('slug');
        const text = form.find('textarea').val().trim();
        const note = form.find('[role=status]');

        if (!token) return note.text('Log in first (see "Reader account").');
        if (text.length < 2) return note.text('Write at least 2 characters.');

        $.ajax({
            url: API + '/articles/' + encodeURIComponent(slug) + '/comments',
            method: 'POST',
            headers: { Authorization: 'Bearer ' + token },
            data: { comment: text }
        }).done(function (res) {
            form.find('textarea').val('');
            note.text(res.message);
        }).fail(function (xhr) {
            if (xhr.status === 401) setToken(null);
            note.text(errorText(xhr));
        });
    });

    function setToken(value) {
        token = value;
        if (value) sessionStorage.setItem('token', value);
        else sessionStorage.removeItem('token');
        $('#api-login').toggleClass('d-none', !!value);
        $('#api-logout').toggleClass('d-none', !value);
    }

    $('#api-login').on('submit', function (event) {
        event.preventDefault();
        const data = { email: $('#api-email').val().trim(), password: $('#api-password').val() };
        if (!data.email || !data.password) return $('#api-message').text('Enter email and password.');

        $.post(API + '/login', data)
            .done(function (res) {
                setToken(res.token);
                $('#api-password').val('');
                $('#api-message').text('Logged in as ' + res.user.name + '.');
            })
            .fail(function (xhr) {
                $('#api-message').text(errorText(xhr));
            });
    });

    $('#api-logout').on('click', function () {
        $.ajax({ url: API + '/logout', method: 'POST', headers: { Authorization: 'Bearer ' + token } })
            .always(function () {
                setToken(null);
                $('#api-message').text('Logged out.');
            });
    });

    $.getJSON(API + '/categories').done(function (res) {
        res.data.forEach(function (c) {
            $('<button type="button" class="btn btn-sm btn-outline-dark">')
                .attr('data-category', c.slug).text(c.name).appendTo('#feed-tabs');
        });
    });

    $('#feed-tabs').on('click', 'button', function () {
        $('#feed-tabs button').removeClass('btn-dark').addClass('btn-outline-dark');
        $(this).removeClass('btn-outline-dark').addClass('btn-dark');
        state.category = $(this).attr('data-category');
        loadArticles(true);
    });

    $('#feed-search').on('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            state.q = $('#feed-search').val().trim();
            loadArticles(true);
        }, 300);
    });

    $('#feed-more').on('click', function () {
        state.page++;
        loadArticles(false);
    });

    setToken(token);
    loadArticles(true);
});
