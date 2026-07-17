#include<stdio.h>

void divide(int arr[], int si, int ei);
void conqure(int arr[], int si, int mid, int ei);

int main()
{
    int n,i;
    printf("Enter the size: ");
    scanf("%d", &n);

    int arr[n];

    for(i=0; i<n; i++)
    {
        printf("Enter %d number: ",i+1);
        scanf("%d", &arr[i]);
    }

    divide(arr,0,n-1);

    for(i=0; i<n; i++)
    {
        printf("%d ",arr[i]);
    }

    return 0;
}

void divide(int arr[], int si, int ei)
{
	int mid;
    if(si >= ei)
    {
        return;
    }

    mid = si + (ei - si) / 2;
    divide(arr,si,mid);
    divide(arr,mid+1,ei);
    conqure(arr, si, mid, ei);
}

void conqure(int arr[], int si, int mid, int ei)
{
    int merged[ei - si + 1],i,j;
    int n = sizeof(merged) / sizeof(int);

    int idx1 = si;
    int idx2 = mid +1;
    int x = 0;

    while(idx1 <= mid && idx2 <= ei)
    {
        if(arr[idx1] <= arr[idx2])
        {
            merged[x++] = arr[idx1++];
        }
        else
        {
            merged[x++] = arr[idx2++];
        }
    }

    while(idx1 <= mid)
    {
        merged[x++] = arr[idx1++];
    }

    while(idx2 <= ei)
    {
        merged[x++] = arr[idx2++];
    }

    for(i=0, j=si; i<n; i++,j++)
    {
        arr[j] = merged[i];
    }
}
