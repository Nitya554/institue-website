#include <stdio.h>

int main()
{
    int a[50], b[50];
    int n, i, key;
    int pos1 = -1, pos2 = -1;
    int low, high, mid, temp, j;

    // Input
    printf("Enter number of elements: ");
    scanf("%d", &n);

    printf("Enter array elements:\n");
    for (i = 0; i < n; i++)
    {
        scanf("%d", &a[i]);
        b[i] = a[i];   // copy for binary search
    }

    printf("Enter element to search: ");
    scanf("%d", &key);

    // ----------------------------
    // Linear Search
    // ----------------------------
    for (i = 0; i < n; i++)
    {
        if (a[i] == key)
        {
            pos1 = i;
            break;
        }
    }

    if (pos1 != -1)
        printf("\nLinear Search: Element found at position %d", pos1 + 1);
    else
        printf("\nLinear Search: Element not found");

    // ----------------------------
    // Sort array for Binary Search
    // (Simple Bubble Sort)
    // ----------------------------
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

    // ----------------------------
    // Binary Search
    // ----------------------------
    low = 0;
    high = n - 1;

    while (low <= high)
    {
        mid = (low + high) / 2;

        if (b[mid] == key)
        {
            pos2 = mid;
            break;
        }
        else if (key < b[mid])
            high = mid - 1;
        else
            low = mid + 1;
    }

    if (pos2 != -1)
        printf("\nBinary Search: Element found at position %d (sorted array)", pos2 + 1);
    else
        printf("\nBinary Search: Element not found");

    return 0;
}
