document.addEventListener("DOMContentLoaded", () => {
new Vue({
    el: '#notes-app',

    data: {
        notes: [],
        newNote: ''
    },

    mounted() {
        this.fetchNotes();
    },

    methods: {

        fetchNotes() {
            fetch('/local/api/notes/', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ action: 'list' })
            })
            .then(res => res.json())
            .then(data => { this.notes = data; });
        },

        createNote() {
            if (!this.newNote.trim()) return;

            fetch('/local/api/notes/', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ action: 'create', text: this.newNote })
            })
            .then(() => {
                this.newNote = '';
                this.fetchNotes();
            });
        },

        updateNote(note) {
            fetch('/local/api/notes/', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ action: 'update', id: note.id, text: note.content })
            })
            .then(() => { this.fetchNotes(); });
        },

        deleteNote(id) {
            fetch('/local/api/notes/', {
                method: 'POST',
                headers: {'Content-Type':'application/json'},
                body: JSON.stringify({ action: 'delete', id })
            })
            .then(() => { this.fetchNotes(); });
        }

    }
});
});