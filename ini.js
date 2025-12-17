// Enviar datos al servidor PHP
fetch("conex.php", {
    method: "POST",
    headers: {
        "Content-Type": "application/x-www-form-urlencoded"
    },
    body: new URLSearchParams({
        nombre: name,
        calificacion: rating,
        comentario: comment
    })
})
.then(response => response.json())
.then(data => {
    if (data.status === "success") {

        showStatus("¡Gracias por tu reseña! Se guardó correctamente.", "bg-green-100 text-green-700");

        // Insertar visualmente la reseña
        addNewReview(name, rating, comment);

        reviewForm.reset();
        selectedRating = 0;
        updateStars(0);

    } else {
        showStatus("Error: " + data.message, "bg-red-100 text-red-700");
    }
})
.catch(error => {
    showStatus("Error al conectar con el servidor.", "bg-red-100 text-red-700");
    console.error(error);
});
