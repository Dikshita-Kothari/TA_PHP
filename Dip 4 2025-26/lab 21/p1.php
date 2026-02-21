/*
SAMPLE DATABASE COMMANDS FOR CRUD
CRUD : CREATE, READ, UPADATE, DELETE
CREATE : CREATE NEW SPACE/ TABLE AND INSERT SOME DATA
READ : ACCESS THE STORED DATA
UPDATE : EDIT EXISTING DATA
DELETE : DELETE SOME DATA

THE COMMANDS ARE : 

    CREATE TABLE Customers (
        CustomerID INT PRIMARY KEY,
        FirstName VARCHAR(50),
        LastName VARCHAR(50),
        Email VARCHAR(100)
    );

    INSERT INTO Customers (CustomerID, FirstName, LastName, Email)
    VALUES (1, 'John', 'Doe', 'john.doe@example.com');

    SELECT * FROM Customers;

    UPDATE Customers
    SET Email = 'john.d@example.com'
    WHERE CustomerID = 1;

    DELETE FROM Customers
    WHERE CustomerID = 1;

*/