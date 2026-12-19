/* PRODUCTS HERO */

.products-hero {
    background: #E8AFC0;
    text-align: center;
    padding: 60px 20px;
}

.products-hero h1 {
    color: white;
    font-size: 38px;
}

.products-hero p {
    color: white;
    font-size: 18px;
}


/* PRODUCTS SECTION */

.products-section {
    padding: 50px 8%;
    text-align: center;
    background: #fff9fb;
}

.products-section h2 {
    color: #d47796;
    font-size: 32px;
}

.section-description {
    color: #777;
    margin-bottom: 35px;
}


/* PRODUCTS CONTAINER */

.products-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
}


/* PRODUCT CARD */

.product-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 3px 12px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.product-card:hover {
    transform: translateY(-7px);
}


/* PRODUCT IMAGE */

.product-card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}


/* PRODUCT INFORMATION */

.product-info {
    padding: 18px;
}

.category {
    color: #d47796;
    font-size: 13px;
}

.product-info h3 {
    color: #333;
    margin: 12px 0;
}

.product-info p {
    color: #777;
    font-size: 14px;
    line-height: 1.5;
}


/* PRICE AND BUTTON */

.product-bottom {
    margin-top: 20px;
}

.price {
    display: block;
    color: #d47796;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
}

.product-bottom button {
    background: #E8AFC0;
    color: white;
    border: none;
    padding: 11px 20px;
    border-radius: 25px;
    cursor: pointer;
    transition: 0.3s;
}

.product-bottom button:hover {
    background: #d47796;
}


/* RESPONSIVE DESIGN */

@media (max-width: 900px) {

    .products-container {
        grid-template-columns: repeat(2, 1fr);
    }

}

@media (max-width: 500px) {

    .products-container {
        grid-template-columns: 1fr;
    }

}