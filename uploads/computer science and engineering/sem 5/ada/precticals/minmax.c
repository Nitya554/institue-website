#include <stdio.h>

void maxMin(int a[], int low, int high, int *max, int *min)
{
    int mid;
    int max1, min1, max2, min2;

    if (low == high)
    {
        *max = a[low];
        *min = a[low];
    }

    else if (high == low + 1)
    {
        if (a[low] > a[high])
        {
            *max = a[low];
            *min = a[high];
        }
        else
        {
            *max = a[high];
            *min = a[low];
        }
    }

    else
    {
        mid = (low + high) / 2;

        maxMin(a, low, mid, &max1, &min1);
        maxMin(a, mid + 1, high, &max2, &min2);

        *max = (max1 > max2) ? max1 : max2;
        *min = (min1 < min2) ? min1 : min2;
    }
}

int main()
{
    int n, i;
    int max, min;
    int a[100];

    printf("Enter number of elements: ");
    scanf("%d", &n);

    printf("Enter elements:\n");
    for (i = 0; i < n; i++)
        scanf("%d", &a[i]);

    maxMin(a, 0, n - 1, &max, &min);

    printf("\nMaximum element = %d", max);
    printf("\nMinimum element = %d", min);

    return 0;
}
