<style>
:root {
    --bg: #1a0b0d;
    --card: rgba(255, 255, 255, 0.06);
    --blur: blur(12px);

    --accent: #b91c1c;                    /* Merah maroon */
    --accent-soft: rgba(185, 28, 28, 0.15);
    --accent-strong: #991b1b;             /* Maroon lebih gelap */

    --text: #fce8e8;
    --border: rgba(255,255,255,0.10);
}

body {
    font-family: "Inter", sans-serif;
    background: radial-gradient(circle at top, #3f0d12, #1a0b0d 70%);
    margin: 0;
    padding: 45px 20px;
    color: var(--text);
}

/* Judul */
h1 {
    text-align: center;
    font-size: 36px;
    font-weight: 700;
    color: var(--accent);
    margin-bottom: 25px;
    letter-spacing: 1.8px;
}

/* Card Glass */
.table-wrap {
    max-width: 1100px;
    margin: auto;
    padding: 30px;
    background: var(--card);
    backdrop-filter: var(--blur);
    border-radius: 22px;
    border: 1px solid var(--border);
    box-shadow:
        0 0 25px rgba(185, 28, 28, 0.13),
        0 25px 45px rgba(0,0,0,0.35);
}

/* Tabel */
table {
    width: 100%;
    border-collapse: collapse;
    border-radius: 14px;
    overflow: hidden;
}

/* Header tabel */
table th {
    background: var(--accent-soft);
    color: var(--accent-strong);
    padding: 14px 12px;
    text-align: left;
    font-size: 14px;
    letter-spacing: .8px;
    border-bottom: 1px solid var(--border);
}

/* Sel tabel */
table td {
    padding: 12px 12px;
    font-size: 14px;
    border-bottom: 1px solid var(--border);
}

/* Warna baris */
table tr:nth-child(even) {
    background: rgba(255,255,255,0.03);
}

/* Hover efek */
table tr:hover {
    background: rgba(185, 28, 28, 0.10);
    transition: .25s ease-in-out;
}

/* Kolom Response */
td:nth-child(5) {
    color: var(--accent);
    font-weight: 600;
}




</style>
<h1>API Contract</h1>
<table border="1" >
   
        <tr>
            <th>Endpoint</th>
            <th>Method</th>
            <th>Autentikasi</th>
            <th>Param/Body</th>
            <th>Response</th>
        </tr>
        <tr>
            <td>/api/v1/health</td>
            <td>GET</td>
            <td>-</td>
            <td>-</td>
            <td>{status: "ok"}
            </td>
        </tr>
        <tr>
            <td>/api/v1/contract</td>
            <td>GET</td>
            <td>-</td>
            <td>-</td>
            <td>contract</td>
        </tr>
        <tr>
            <td>/api/v1/auth/login</td>
            <td>POST</td>
            <td>-</td>
            <td>{email,password}</td>
            <td>{token}</td>
        </tr>
        <tr>
            <td>/api/v1/users</td>
            <td>GET</td>
            <td>Bearer</td>
            <td>page,per_page</td>
            <td>{Meta{...}, data{...}}</td>
        </tr>
        <tr>
            <td>/api/v1/users{id}</td>
            <td>GET</td>
            <td>Bearer</td>
            <td>{id}</td>
            <td>{id,name,email,role}</td>
        </tr>
        <tr>
            <td>/api/v1/users</td>
            <td>POST</td>
            <td>Bearer(admin)</td>
            <td>{id,name,email,role}</td>
            <td>Created (201)</td>
        </tr>
        <tr>
            <td>/api/v1/users/{id}</td>
            <td>PUT</td>
            <td>Bearer(admin)</td>
            <td>{name?,email?,password?,role?}</td>
            <td>Updated (200)</td>
        </tr>
        <tr>
            <td>/api/v1/users/{id}</td>
            <td>DELETE</td>
            <td>Bearer(admin)</td>
            <td>{id}</td>
            <td>Delete (200)</td>
        </tr>
        <tr>
            <td>/api/v1/upload</td>
            <td>POST</td>
            <td>Bearer</td>
            <td>{file}</td>
            <td>{filename url}</td>
        </tr>
        <tr>
            <td>/api/v1/version</td>
            <td>GET</td>
            <td>-</td>
            <td>-</td>
            <td>{version}</td>
        </tr>
</table>