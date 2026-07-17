#include <stdio.h>
#include <time.h>

int main()
{
    int a[50], b[50], c[50];
    int n, i, j, temp, flag;
    clock_t start, end;
    double time_taken;

    // Input
    printf("Enter number of elements: ");
    scanf("%d", &n);

    printf("Enter array elements:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &a[i]);
        b[i] = a[i];   
        c[i] = a[i];   
    }

    // -----------------------------
    // 1. Classic Bubble Sort
    // -----------------------------
    start = clock();

    for (i = 0; i < n - 1; i++)
    {
        for (j = 0; j < n - 1; j++)
        {
            if (a[j] > a[j + 1])
            {
                temp = a[j];
                a[j] = a[j + 1];
                a[j + 1] = temp;
            }
        }
    }

    end = clock();
    time_taken = (double)(end - start) / CLOCKS_PER_SEC;

    printf("\n--- Classic Bubble Sort ---");
    printf("\nSorted array:\n");
    for (i = 0; i < n; i++)
        printf("%d ", a[i]);

    printf("\nTime Taken: %f seconds", time_taken);
   
    // -----------------------------
    // 2. Semi-Optimal Bubble Sort
    // -----------------------------
    start = clock();

    for (i = 0; i < n - 1; i++)
    {
        for (j = 0; j < n - i - 1; j++)
        {
            if (b[j] > b[j + 1])
            {
                temp = b[j];
                b[j] = b[j + 1];
                b[j + 1] = temp;
            }
        }
    }

    end = clock();
    time_taken = (double)(end - start) / CLOCKS_PER_SEC;

    printf("\n\n--- Semi-Optimal Bubble Sort ---");
    printf("\nSorted array:\n");
    for (i = 0; i < n; i++)
        printf("%d ", b[i]);

    printf("\nTime Taken: %f seconds", time_taken);
  
    // -----------------------------
    // 3. Optimal Bubble Sort
    // -----------------------------
    start = clock();

    for (i = 0; i < n - 1; i++)
    {
        flag = 0;
        for (j = 0; j < n - i - 1; j++)
        {
            if (c[j] > c[j + 1])
            {
                temp = c[j];
                c[j] = c[j + 1];
                c[j + 1] = temp;
                flag = 1;
            }
        }
        if (flag == 0)
            break;
    }

    end = clock();
    time_taken = (double)(end - start) / CLOCKS_PER_SEC;

    printf("\n\n--- Optimal Bubble Sort ---");
    printf("\nSorted array:\n");
    for (i = 0; i < n; i++)
        printf("%d ", c[i]);

    printf("\nTime Taken: %f seconds", time_taken);
  

    return 0;
}
