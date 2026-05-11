<?php

require_once "classes/Book.php";
require_once "classes/Member.php";

$book1 = new Book("Kamus Indonesia - Zimbabwe", "John Alatas", "1999", 13);
$book2 = new Book("Siluman Ziaf", "Ribut Samson", "2013", 27);
$book3 = new Book("Ini apaan?", "Anto Sumanto", "2025", 0);

$member1 = new Member("Wowo", "wowo@email.com", "M001");
$member2 = new Member("Joko", "joko@email.com", "M002");

?>

<html>
  <head>
    <title>Perpustakaan</title>
    <style>
      table {
        border-collapse: collapse;
        width: 70%;
        margin-bottom: 30px;
      }

      th, td {
        border: 1px, solid black;
        padding: 10px;
      }

      th {
        background-color: #dddddd;
      }
    </style>
  </head>
  <body>
    <h2>Book Catalogue</h2>

    <table>
      <tr>
        <th>Title</th>
        <th>Author</th>
        <th>Year</th>
        <th>Stock</th>
        <th>Status</th>
      </tr>

      <tr>
        <td><?= $book1->getTitle() ?></td>
        <td><?= $book1->getAuthor() ?></td>
        <td><?= $book1->getYear() ?></td>
        <td><?= $book1->getStock() ?></td>
        <td><?= $book1->checkAvailability() ? "Available" : "Not Available" ?></td>
      </tr>

      <tr>
        <td><?= $book2->getTitle() ?></td>
        <td><?= $book2->getAuthor() ?></td>
        <td><?= $book2->getYear() ?></td>
        <td><?= $book2->getStock() ?></td>
        <td><?= $book2->checkAvailability() ? "Available" : "Not Available" ?></td>
      </tr>

      <tr>
        <td><?= $book3->getTitle() ?></td>
        <td><?= $book3->getAuthor() ?></td>
        <td><?= $book3->getYear() ?></td>
        <td><?= $book3->getStock() ?></td>
        <td><?= $book3->checkAvailability() ? "Available" : "Not Available" ?></td>
      </tr>
    </table>

    <h2>Member List</h2>

    <table>
      <tr>
        <th>Profile</th>
      </tr>

      <tr>
        <td><?= $member1->getProfile() ?></td>
      </tr>

      <tr>
        <td><?= $member2->getProfile() ?></td>
      </tr>
    </table>
  </body>
</html>