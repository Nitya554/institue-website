#include <stdio.h>
#include <conio.h>
#include <string.h>

int i = 0;
char input[50];

void E();
void Eprime();
void T();
void Tprime();
void F();

void E() {
    T();
    Eprime();
}

void Eprime() {
    if (input[i] == '+') {
        i++;
        T();
        Eprime();
    }
}

void T() {
    F();
    Tprime();
}

void Tprime() {
    if (input[i] == '*') {
        i++;
        F();
        Tprime();
    }
}

void F() {
    if (input[i] == 'i') {
        i++;
    }
    else if (input[i] == '(') {
        i++;
        E();
        if (input[i] == ')')
            i++;
        else {
            printf("\nInvalid Expression");
            getch();
            exit(0);
        }
    }
    else {
        printf("\nInvalid Expression");
        getch();
        exit(0);
    }
}

int main() {
    printf("Enter the string: ");
    scanf("%s", input);

    E();

    if (i == strlen(input))
        printf("\nString is Accepted");
    else
        printf("\nString is Rejected");

    getch();
    return 0;
}
