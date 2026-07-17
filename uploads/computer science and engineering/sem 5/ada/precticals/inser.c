#include <stdio.h>

int main()
{
    int a[50], n, i, j, key;

    // Input number of elements
    printf("Enter number of elements: ");
    scanf("%d", &n);

    // Input array elements
    printf("Enter array elements:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &a[i]);
    }

    // Insertion Sort Algorithm
    // Time Complexity:
    // Outer loop runs (n - 1) times
    // Inner loop may run up to i times

    for (i = 1; i < n; i++)
    {
        key = a[i];      // Constant time → O(1)
        j = i - 1;

        while (j >= 0 && a[j] > key)   // Comparisons and shifts
        {
            a[j + 1] = a[j];
            j--;
        }
        a[j + 1] = key;   // Insert element
    }

    // Display sorted array
    printf("Sorted array:\n");
    for (i = 0; i < n; i++)
    {
        printf("%d ", a[i]);
    }

    return 0;
}