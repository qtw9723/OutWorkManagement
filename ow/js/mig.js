document.getElementById('plain').addEventListener('input', () => {
    const passwords = document.getElementById('plain').value.split('\n');
    fetch('api/hash.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ passwords })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('hashed').value = data.hashes.join('\n');
    });
});