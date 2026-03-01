<div id="notes-app">
    <h2>Notes</h2>

    <input v-model="newNote" placeholder="New note"/>
    <button @click="createNote">Create</button>

    <ul>
        <li v-for="note in notes" :key="note.id">
            <div>{{ note.content }}</div>
            <input v-model="note.content"/>
            <button @click="updateNote(note)">Save</button>
            <button @click="deleteNote(note.id)">Delete</button>
        </li>
    </ul>
</div>
